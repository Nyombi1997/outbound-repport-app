<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Customer extends Model
{
    protected string $table = 'customers';

    public function all(array $filters, array $user): array
    {
        if (!$this->tableExists($this->table)) {
            return [];
        }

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
            $where[] = 'c.campaign = :campaign';
            $params['campaign'] = $filters['campaign'];
        }

        $stmt = $this->db()->prepare(
            "SELECT c.*
             FROM {$this->table} c
             WHERE " . implode(' AND ', $where) . "
             ORDER BY c.updated_at DESC, c.id DESC"
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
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
            "SELECT c.*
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
            "SELECT w.*, u.full_name AS assigned_agent
             FROM work_items w
             JOIN users u ON u.id = w.assigned_user_id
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

        if ($user['role'] === 'agent' && !$this->findForUser($customerId, $user)) {
            return [];
        }

        $stmt = $this->db()->prepare(
            "SELECT h.*, u.full_name AS created_by_name
             FROM customer_history h
             LEFT JOIN users u ON u.id = h.created_by
             WHERE h.customer_id = :customer_id
             ORDER BY h.created_at DESC, h.id DESC"
        );
        $stmt->execute(['customer_id' => $customerId]);

        return $stmt->fetchAll();
    }

    public function syncFromWorkItem(array $data, ?int $workItemId, int $createdBy, string $source = 'work_item_import', bool $writeHistory = true): void
    {
        $customerId = trim((string) ($data['customer_id'] ?? ''));
        if ($customerId === '' || !$this->tableExists($this->table)) {
            return;
        }

        $payload = [
            'customer_id' => $customerId,
            'customer_key' => trim((string) ($data['customer_key'] ?? '')),
            'customer_name' => trim((string) ($data['customer_name'] ?? '')),
            'service_id' => trim((string) ($data['service_id'] ?? '')),
            'gpon_plan' => trim((string) ($data['gpon_plan'] ?? '')),
            'ont_serial_number' => trim((string) ($data['ont_serial_number'] ?? '')),
            'start_date' => $data['start_date'] ?? null,
            'email_address' => trim((string) ($data['email_address'] ?? '')),
            'contact_number' => trim((string) ($data['contact_number'] ?? '')),
            'customer_address' => trim((string) ($data['customer_address'] ?? '')),
            'last_top_up_expiry' => $data['last_top_up_expiry'] ?? null,
            'days_since_last_top_up' => (int) ($data['days_since_last_top_up'] ?? 0),
            'customer_status' => trim((string) ($data['customer_status'] ?? '')),
            'campaign' => trim((string) ($data['campaign'] ?? '')),
            'latest_work_item_id' => $workItemId,
            'source_file' => trim((string) ($data['source_file'] ?? '')),
            'last_loaded_at' => date('Y-m-d H:i:s'),
        ];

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
                customer_key = VALUES(customer_key),
                customer_name = VALUES(customer_name),
                service_id = VALUES(service_id),
                gpon_plan = VALUES(gpon_plan),
                ont_serial_number = VALUES(ont_serial_number),
                start_date = VALUES(start_date),
                email_address = VALUES(email_address),
                contact_number = VALUES(contact_number),
                customer_address = VALUES(customer_address),
                last_top_up_expiry = VALUES(last_top_up_expiry),
                days_since_last_top_up = VALUES(days_since_last_top_up),
                customer_status = VALUES(customer_status),
                campaign = VALUES(campaign),
                latest_work_item_id = VALUES(latest_work_item_id),
                source_file = VALUES(source_file),
                last_loaded_at = VALUES(last_loaded_at),
                updated_at = NOW()"
        );
        $stmt->execute($payload);

        if ($writeHistory) {
            $this->addHistory($customerId, $source, $workItemId, null, $createdBy, $payload);
        }
    }

    public function syncFromReport(array $report, string $source, int $reportId, int $createdBy, ?array $workItem = null): void
    {
        $customerId = trim((string) ($report['customer_id'] ?? ''));
        if ($customerId === '' || !$this->tableExists($this->table)) {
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

        $this->syncFromWorkItem($payload, $payload['latest_work_item_id'], $createdBy, $source, false);
        $this->addHistory($customerId, $source, $payload['latest_work_item_id'], $reportId, $createdBy, $report);
    }

    private function addHistory(string $customerId, string $source, ?int $workItemId, ?int $reportId, int $createdBy, array $payload): void
    {
        if (!$this->tableExists('customer_history')) {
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
            'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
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
                WHERE w.customer_id = {$prefix}customer_id AND w.assigned_user_id = :customer_agent_id
            ) OR EXISTS (
                SELECT 1 FROM reports r
                WHERE r.customer_id = {$prefix}customer_id AND r.agent_user_id = :customer_agent_id
            ))";
            $params['customer_agent_id'] = $user['id'];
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
