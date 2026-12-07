<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class WorkItem extends Model
{
    protected string $table = 'work_items';

    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} ({$columns}, created_at, updated_at)
             VALUES ({$placeholders}, NOW(), NOW())"
        );
        $stmt->execute($data);

        return (int) $this->db()->lastInsertId();
    }

    private function projection(): string
    {
        $fields = [];
        foreach (array_diff(Customer::PROFILE_FIELDS, ['manual_start_date', 'start_date']) as $field) {
            $fields[] = "CASE WHEN c.id IS NULL THEN w.{$field} ELSE c.{$field} END AS {$field}";
        }
        $fields[] = 'CASE WHEN c.id IS NULL THEN w.start_date ELSE COALESCE(c.manual_start_date, c.start_date) END AS start_date';
        return 'w.*, c.id AS central_customer_id, u.full_name AS assigned_agent, ' . implode(', ', $fields);
    }

    public function find(int $id, array $user, bool $pending = false): ?array
    {
        $filters = ['id' => $id, 'progress_status' => $pending ? 'pending' : ''];
        if ($id <= 0) {
            return null;
        }
        return $this->filter($filters, $user)[0] ?? null;
    }

    public function filter(array $filters, array $user, ?int $page = null): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $stmt = $this->db()->prepare(
            "SELECT {$this->projection()}
             FROM {$this->table} w
             JOIN users u ON u.id = w.assigned_user_id
             LEFT JOIN customers c ON c.customer_id = w.customer_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY w.id DESC" . ($page === null ? '' : ' LIMIT 51 OFFSET ' . (($page - 1) * 50))
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function assignmentSummary(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $importDateField = 'COALESCE(w.imported_at, w.created_at)';
        $stmt = $this->db()->prepare(
            "SELECT COUNT(w.id) AS total,
                    MIN({$importDateField}) AS first_imported_at,
                    MAX({$importDateField}) AS last_imported_at,
                    MIN(w.completed_at) AS first_submitted_at,
                    MAX(w.completed_at) AS last_submitted_at
             FROM {$this->table} w
             WHERE " . implode(' AND ', $where)
        );
        $stmt->execute($params);
        $row = $stmt->fetch() ?: [];

        return [
            'total' => (int) ($row['total'] ?? 0),
            'first_imported_at' => $row['first_imported_at'] ?? null,
            'last_imported_at' => $row['last_imported_at'] ?? null,
            'first_submitted_at' => $row['first_submitted_at'] ?? null,
            'last_submitted_at' => $row['last_submitted_at'] ?? null,
        ];
    }

    public function markCompleted(int $id, int $agentId): bool
    {
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET progress_status = 'completed', completed_at = COALESCE(completed_at, NOW()), updated_at = NOW()
             WHERE id = :id AND assigned_user_id = :agent AND progress_status = 'pending'"
        );
        $stmt->execute(['id' => $id, 'agent' => $agentId]);
        return $stmt->rowCount() === 1;
    }

    public function metrics(array $filters, array $user, ?string $group = null): array
    {
        unset($filters['progress_status']);
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $label = match ($group) {
            'agent' => 'u.full_name AS label, u.id AS agent_id,',
            'campaign' => 'w.campaign AS label,',
            default => '',
        };
        $groupBy = match ($group) {
            'agent' => 'GROUP BY u.id, u.full_name ORDER BY total DESC, label',
            'campaign' => 'GROUP BY w.campaign ORDER BY total DESC, label',
            default => '',
        };
        $stmt = $this->db()->prepare(
            "SELECT {$label} COUNT(w.id) AS total,
                    COUNT(DISTINCT c.id) AS customers,
                    COUNT(CASE WHEN w.progress_status = 'completed' THEN 1 END) AS completed,
                    COUNT(CASE WHEN w.progress_status = 'pending' THEN 1 END) AS pending,
                    GROUP_CONCAT(DISTINCT w.campaign ORDER BY w.campaign SEPARATOR ', ') AS campaigns,
                    MAX(w.created_at) AS last_assignment
             FROM work_items w JOIN users u ON u.id = w.assigned_user_id
             LEFT JOIN customers c ON c.customer_id = w.customer_id
             WHERE " . implode(' AND ', $where) . " {$groupBy}"
        );
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['percent'] = $row['total'] > 0 ? (int) round(100 * $row['completed'] / $row['total']) : 0;
        }
        return $group === null ? $rows[0] : $rows;
    }

    private function buildWhere(array $filters, array $user, string $prefix = ''): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($user['role'] === 'agent') {
            $where[] = "{$prefix}assigned_user_id = :assigned_user_id";
            $params['assigned_user_id'] = $user['id'];
        } elseif (!empty($filters['agent_user_id'])) {
            $where[] = "{$prefix}assigned_user_id = :assigned_user_id";
            $params['assigned_user_id'] = $filters['agent_user_id'];
        }

        if (in_array($filters['progress_status'] ?? '', ['pending', 'completed', 'reassigned', 'cancelled'], true)) {
            $where[] = "{$prefix}progress_status = :progress_status";
            $params['progress_status'] = $filters['progress_status'];
        }

        if (!empty($filters['campaign'])) {
            $where[] = "{$prefix}campaign = :campaign";
            $params['campaign'] = $filters['campaign'];
        }

        if (!empty($filters['year'])) {
            $where[] = "YEAR({$prefix}created_at) = :year";
            $params['year'] = $filters['year'];
        }
        if (!empty($filters['month'])) {
            $where[] = "MONTH({$prefix}created_at) = :month";
            $params['month'] = $filters['month'];
        }
        if (!empty($filters['call_date'])) {
            $where[] = "DATE({$prefix}created_at) = :call_date";
            $params['call_date'] = $filters['call_date'];
        }

        if (!empty($filters['created_from'])) {
            $where[] = "{$prefix}created_at >= :created_from";
            $params['created_from'] = $filters['created_from'];
        }

        if (!empty($filters['created_to'])) {
            $where[] = "{$prefix}created_at < DATE_ADD(:created_to, INTERVAL 1 DAY)";
            $params['created_to'] = $filters['created_to'];
        }

        if (!empty($filters['id'])) {
            $where[] = "{$prefix}id = :id";
            $params['id'] = $filters['id'];
        }

        foreach (['customer_id', 'customer_name', 'service_id', 'gpon_plan'] as $field) {
            if (($filters[$field] ?? '') !== '') {
                $where[] = "CASE WHEN c.id IS NULL THEN w.{$field} ELSE c.{$field} END LIKE :{$field}";
                $params[$field] = '%' . $filters[$field] . '%';
            }
        }

        return [$where, $params];
    }

}
