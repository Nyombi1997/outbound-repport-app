<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Services\CustomerLifetime;

class Customer extends Model
{
    public const PROFILE_FIELDS = [
        'customer_key', 'customer_name', 'service_id', 'gpon_plan', 'ont_serial_number', 'start_date',
        'email_address', 'contact_number', 'customer_address', 'last_top_up_expiry', 'days_since_last_top_up',
        'customer_status', 'manual_start_date',
    ];

    protected string $table = 'customers';

    public function countFiltered(array $filters, array $user): int
    {
        [$where, $params] = $this->listCriteria($filters, $user);
        $stmt = $this->db()->prepare('SELECT COUNT(*) FROM customers c WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function all(array $filters, array $user, ?int $page = null): array
    {
        [$where, $params] = $this->listCriteria($filters, $user);
        $stmt = $this->db()->prepare(
            "SELECT c.* FROM customers c WHERE " . implode(' AND ', $where) .
            " ORDER BY c.updated_at DESC, c.id DESC" . ($page === null ? '' : ' LIMIT 51 OFFSET ' . (($page - 1) * 50))
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function listCriteria(array $filters, array $user): array
    {
        [$where, $params] = $this->buildAccessWhere($user, 'c.');

        if (!empty($filters['customer_id'])) {
            $where[] = 'c.customer_id LIKE :customer_id';
            $params['customer_id'] = '%' . $filters['customer_id'] . '%';
        }

        if (!empty($filters['customer_name'])) {
            $where[] = 'c.customer_name LIKE :customer_name';
            $params['customer_name'] = '%' . $filters['customer_name'] . '%';
        }

        if (!empty($filters['campaign'])) {
            $agentScope = $user['role'] === 'agent';
            $where[] = "(EXISTS (SELECT 1 FROM work_items wc WHERE wc.customer_id = c.customer_id AND wc.campaign = :work_campaign"
                . ($agentScope ? ' AND wc.assigned_user_id = :campaign_agent' : '') . ')
                OR EXISTS (SELECT 1 FROM reports rc WHERE rc.customer_id = c.customer_id AND rc.extra_column_2 = :report_campaign'
                . ($agentScope ? ' AND rc.agent_user_id = :campaign_report_agent' : '') . '))';
            if ($agentScope) {
                $params['campaign_agent'] = $user['id'];
                $params['campaign_report_agent'] = $user['id'];
            }
            $params['work_campaign'] = $filters['campaign'];
            $params['report_campaign'] = $filters['campaign'];
        }

        return [$where, $params];
    }

    public function findForUser(string $customerId, array $user): ?array
    {
        if (!$this->tableExists($this->table)) {
            return null;
        }

        [$where, $params] = $this->buildAccessWhere($user, 'c.');
        $where[] = 'c.customer_id = :customer_id';
        $params['customer_id'] = $customerId;

        $stmt = $this->db()->prepare(
            "SELECT c.*, LEAST(c.created_at,
                COALESCE((SELECT MIN(w.created_at) FROM work_items w WHERE w.customer_id = c.customer_id), c.created_at),
                COALESCE((SELECT MIN(r.created_at) FROM reports r WHERE r.customer_id = c.customer_id), c.created_at)
             ) AS first_seen_at
             FROM {$this->table} c
             WHERE " . implode(' AND ', $where) . "
             LIMIT 1"
        );
        $stmt->execute($params);

        return $stmt->fetch() ?: null;
    }

    public function workItems(string $customerId, array $user): array
    {
        [$where, $params] = $this->buildWorkItemWhere($user, 'w.');
        $where[] = 'w.customer_id = :customer_id';
        $params['customer_id'] = $customerId;

        $stmt = $this->db()->prepare(
            "SELECT w.*, u.full_name AS assigned_agent, author.full_name AS assignment_author
             FROM work_items w
             JOIN users u ON u.id = w.assigned_user_id
             JOIN users author ON author.id = w.imported_by
             WHERE " . implode(' AND ', $where) . "
             ORDER BY w.updated_at DESC, w.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function reports(string $customerId, array $user): array
    {
        [$where, $params] = $this->buildReportWhere($user, 'r.');
        $where[] = 'r.customer_id = :customer_id';
        $params['customer_id'] = $customerId;

        $stmt = $this->db()->prepare(
            "SELECT r.*, u.full_name AS agent_name_label
             FROM reports r
             JOIN users u ON u.id = r.agent_user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY r.call_date DESC, r.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function history(string $customerId, array $user): array
    {
        if (!$this->tableExists('customer_history')) {
            return [];
        }

        $scope = '';
        $parameters = ['customer_id' => $customerId];
        if ($user['role'] === 'agent') {
            $scope = " AND ((h.report_id IS NOT NULL AND r.agent_user_id = :report_agent)
                         OR (h.report_id IS NULL AND h.source IN ('work_item_import','assignment','reassignment')
                             AND w.assigned_user_id = :work_agent
                             AND JSON_VALID(h.payload_json)
                             AND JSON_UNQUOTE(JSON_EXTRACT(h.payload_json, '$.assigned_user_id')) = :snapshot_agent))";
            $parameters += [
                'report_agent' => $user['id'], 'work_agent' => $user['id'],
                'snapshot_agent' => (string) $user['id'],
            ];
        }

        $stmt = $this->db()->prepare(
            "SELECT h.*, u.full_name AS created_by_name,
                    r.agent_user_id AS report_agent_id, w.assigned_user_id AS work_agent_id
             FROM customer_history h
             LEFT JOIN users u ON u.id = h.created_by
             LEFT JOIN reports r ON r.id = h.report_id AND r.customer_id = h.customer_id
             LEFT JOIN work_items w ON w.id = h.work_item_id AND w.customer_id = h.customer_id
             WHERE h.customer_id = :customer_id" . $scope . "
             ORDER BY h.created_at, h.id"
        );
        $stmt->execute($parameters);
        $rows = $stmt->fetchAll();
        if ($user['role'] === 'agent') {
            foreach ($rows as &$row) {
                if ($row['source'] !== 'work_item_import') {
                    continue;
                }
                $data = json_decode((string) $row['payload_json'], true);
                if (is_array($data) && isset($data['changes'])) {
                    unset($data['changes']);
                    $row['payload_json'] = json_encode($data, JSON_THROW_ON_ERROR);
                }
            }
        }
        return $rows;
    }

    public function syncFromWorkItem(array $data, ?int $workItemId, int $createdBy, string $source = 'work_item_import', bool $writeHistory = true): void
    {
        $customerId = trim((string) ($data['customer_id'] ?? ''));
        if ($customerId === '') {
            return;
        }

        $payload = [
            'customer_id' => $customerId,
            'customer_key' => trim((string) ($data['customer_key'] ?? '')),
            'customer_name' => trim((string) ($data['customer_name'] ?? '')),
            'service_id' => trim((string) ($data['service_id'] ?? '')),
            'gpon_plan' => trim((string) ($data['gpon_plan'] ?? '')),
            'ont_serial_number' => trim((string) ($data['ont_serial_number'] ?? '')),
            'start_date' => CustomerLifetime::validDate($data['start_date'] ?? null),
            'email_address' => trim((string) ($data['email_address'] ?? '')),
            'contact_number' => trim((string) ($data['contact_number'] ?? '')),
            'customer_address' => trim((string) ($data['customer_address'] ?? '')),
            'last_top_up_expiry' => $data['last_top_up_expiry'] ?? null,
            'days_since_last_top_up' => ($data['days_since_last_top_up'] ?? '') === '' ? null : (int) $data['days_since_last_top_up'],
            'customer_status' => trim((string) ($data['customer_status'] ?? '')),
            'campaign' => trim((string) ($data['campaign'] ?? '')),
            'latest_work_item_id' => $workItemId,
            'source_file' => trim((string) ($data['source_file'] ?? '')),
            'last_loaded_at' => date('Y-m-d H:i:s'),
        ];

        $fields = array_diff(self::PROFILE_FIELDS, ['manual_start_date', 'days_since_last_top_up']);
        $updates = array_map(static fn (string $field): string =>
            "{$field} = COALESCE(NULLIF(VALUES({$field}), ''), {$field})", $fields);
        foreach (['start_date', 'last_top_up_expiry'] as $field) {
            $index = array_search($field, $fields, true);
            $updates[$index] = "{$field} = COALESCE(VALUES({$field}), {$field})";
        }
        $updates[] = 'days_since_last_top_up = IF(:has_days, VALUES(days_since_last_top_up), days_since_last_top_up)';
        $updates[] = 'campaign = VALUES(campaign)';
        $updates[] = 'latest_work_item_id = VALUES(latest_work_item_id)';
        $updates[] = 'source_file = VALUES(source_file)';
        $updates[] = 'last_loaded_at = VALUES(last_loaded_at)';
        $updateFields = $source === 'work_item_import' ? implode(', ', $updates) : 'customer_id = customer_id';
        if ($source === 'work_item_import') {
            $payload['has_days'] = (int) ($payload['days_since_last_top_up'] !== null);
        }
        $payload['days_since_last_top_up'] ??= 0;

        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table}
                (customer_id, customer_key, customer_name, service_id, gpon_plan, ont_serial_number, start_date,
                 email_address, contact_number, customer_address, last_top_up_expiry, days_since_last_top_up,
                 customer_status, campaign, latest_work_item_id, source_file, last_loaded_at, created_at, updated_at)
             VALUES
                (:customer_id, :customer_key, :customer_name, :service_id, :gpon_plan, :ont_serial_number, :start_date,
                 :email_address, :contact_number, :customer_address, :last_top_up_expiry, :days_since_last_top_up,
                 :customer_status, :campaign, :latest_work_item_id, :source_file, :last_loaded_at, NOW(), NOW())
             ON DUPLICATE KEY UPDATE
                {$updateFields},
                updated_at = NOW()"
        );
        $stmt->execute($payload);

        if ($writeHistory) {
            unset($payload['last_loaded_at']);
            $payload['assigned_user_id'] = $data['assigned_user_id'] ?? null;
            $this->addHistory($customerId, $source, $workItemId, null, $createdBy, $payload);
        }
    }

    public function syncFromReport(array $report, string $source, int $reportId, int $createdBy, ?array $workItem = null): void
    {
        $customerId = trim((string) ($report['customer_id'] ?? ''));
        if ($customerId === '') {
            return;
        }

        $payload = [
            'customer_id' => $customerId,
            'customer_key' => trim((string) ($workItem['customer_key'] ?? '')),
            'customer_name' => trim((string) ($report['customer_name'] ?? $workItem['customer_name'] ?? '')),
            'service_id' => trim((string) ($workItem['service_id'] ?? '')),
            'gpon_plan' => trim((string) ($report['package_name'] ?? $workItem['gpon_plan'] ?? '')),
            'ont_serial_number' => trim((string) ($report['ont_serial_number'] ?? $workItem['ont_serial_number'] ?? '')),
            'start_date' => $workItem['start_date'] ?? null,
            'email_address' => trim((string) ($workItem['email_address'] ?? '')),
            'contact_number' => trim((string) ($report['contact'] ?? $workItem['contact_number'] ?? '')),
            'customer_address' => trim((string) ($workItem['customer_address'] ?? $report['extra_column_3'] ?? '')),
            'last_top_up_expiry' => $workItem['last_top_up_expiry'] ?? null,
            'days_since_last_top_up' => (int) ($workItem['days_since_last_top_up'] ?? 0),
            'customer_status' => trim((string) ($workItem['customer_status'] ?? '')),
            'campaign' => trim((string) ($report['extra_column_2'] ?? $workItem['campaign'] ?? '')),
            'latest_work_item_id' => $workItem ? (int) $workItem['id'] : null,
            'source_file' => trim((string) ($workItem['source_file'] ?? '')),
            'last_loaded_at' => date('Y-m-d H:i:s'),
        ];

        if (!$workItem || empty($workItem['central_customer_id'])) {
            $this->syncFromWorkItem($payload, $payload['latest_work_item_id'], $createdBy, $source, false);
        }
        if ($source === 'report_store' && $workItem) {
            $report['customer_status'] = $workItem['customer_status'];
            $report['customer_snapshot'] = array_intersect_key($workItem, array_flip(self::PROFILE_FIELDS));
        }
        $this->addHistory($customerId, $source, $payload['latest_work_item_id'], $reportId, $createdBy, $report);
    }

    public function correctStartDate(string $customerId, string $date, int $userId): bool
    {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $query = $db->prepare('SELECT start_date, manual_start_date FROM customers WHERE customer_id = ? FOR UPDATE');
            $query->execute([$customerId]);
            $customer = $query->fetch();
            if ($customer && $customer['manual_start_date'] !== $date) {
                $db->prepare('UPDATE customers SET manual_start_date = ?, updated_at = NOW() WHERE customer_id = ?')
                    ->execute([$date, $customerId]);
                $this->addHistory($customerId, 'start_date_correction', null, null, $userId, [
                    'before' => $customer['manual_start_date'] ?? $customer['start_date'],
                    'after' => $date,
                ]);
            }
            $db->commit();
            return (bool) $customer;
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }

    public function addHistory(string $customerId, string $source, ?int $workItemId, ?int $reportId, int $createdBy, array $payload): void
    {
        $json = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $last = $this->db()->prepare(
            'SELECT source, payload_json, created_by FROM customer_history
             WHERE customer_id = :customer AND work_item_id <=> :work_item AND report_id <=> :report
             ORDER BY id DESC LIMIT 1'
        );
        $last->execute(['customer' => $customerId, 'work_item' => $workItemId, 'report' => $reportId]);
        $previous = $last->fetch();
        if ($source !== 'work_item_import' && $previous && $previous['source'] === $source && $previous['payload_json'] === $json
            && (int) $previous['created_by'] === $createdBy) {
            return;
        }

        $stmt = $this->db()->prepare(
            "INSERT INTO customer_history
                (customer_id, work_item_id, report_id, source, payload_json, created_by, created_at)
             VALUES
                (:customer_id, :work_item_id, :report_id, :source, :payload_json, :created_by, NOW())"
        );
        $stmt->execute([
            'customer_id' => $customerId,
            'work_item_id' => $workItemId,
            'report_id' => $reportId,
            'source' => $source,
            'payload_json' => $json,
            'created_by' => $createdBy,
        ]);
    }

    private function buildAccessWhere(array $user, string $prefix): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($user['role'] === 'agent') {
            $where[] = "(EXISTS (
                SELECT 1 FROM work_items w
                WHERE w.customer_id = {$prefix}customer_id AND w.assigned_user_id = :customer_agent_id AND w.progress_status IN ('pending','completed')
            ) OR EXISTS (
                SELECT 1 FROM reports r
                WHERE r.customer_id = {$prefix}customer_id AND r.agent_user_id = :customer_report_agent_id
            ))";
            $params['customer_agent_id'] = $user['id'];
            $params['customer_report_agent_id'] = $user['id'];
        }

        return [$where, $params];
    }

    private function buildWorkItemWhere(array $user, string $prefix): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($user['role'] === 'agent') {
            $where[] = "{$prefix}assigned_user_id = :assigned_user_id";
            $params['assigned_user_id'] = $user['id'];
        }

        return [$where, $params];
    }

    private function buildReportWhere(array $user, string $prefix): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($user['role'] === 'agent') {
            $where[] = "{$prefix}agent_user_id = :agent_user_id";
            $params['agent_user_id'] = $user['id'];
        }

        return [$where, $params];
    }

    private function tableExists(string $table): bool
    {
        static $exists = [];

        if (isset($exists[$table])) {
            return $exists[$table];
        }

        $stmt = $this->db()->prepare(
            "SELECT COUNT(*)
             FROM INFORMATION_SCHEMA.TABLES
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = :table"
        );
        $stmt->execute(['table' => $table]);
        $exists[$table] = (int) $stmt->fetchColumn() > 0;

        return $exists[$table];
    }
}
