<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class WorkItem extends Model
{
    protected string $table = 'work_items';

    public function create(array $data): int
    {
        $data = $this->onlyExistingColumns($data);

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} ({$columns}, created_at, updated_at)
             VALUES ({$placeholders}, NOW(), NOW())"
        );
        $stmt->execute($data);

        return (int) $this->db()->lastInsertId();
    }

    public function findImportMatch(?string $customerId, ?string $serviceId): ?array
    {
        $where = [];
        $params = [];

        if ($customerId !== null && $customerId !== '') {
            $where[] = 'customer_id = :customer_id';
            $params['customer_id'] = $customerId;
        }

        if ($serviceId !== null && $serviceId !== '') {
            $where[] = 'service_id = :service_id';
            $params['service_id'] = $serviceId;
        }

        if ($where === []) {
            return null;
        }

        $stmt = $this->db()->prepare(
            "SELECT *
             FROM {$this->table}
             WHERE " . implode(' OR ', $where) . "
             ORDER BY id DESC
             LIMIT 1"
        );
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public function updateImportData(int $id, array $data): void
    {
        unset($data['progress_status']);
        $data = $this->onlyExistingColumns($data);

        $assignments = [];
        foreach (array_keys($data) as $column) {
            $assignments[] = "{$column} = :{$column}";
        }

        $data['id'] = $id;
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET " . implode(', ', $assignments) . ", updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute($data);
    }

    private function onlyExistingColumns(array $data): array
    {
        foreach (array_keys($data) as $column) {
            if (!$this->hasColumn($column)) {
                unset($data[$column]);
            }
        }

        return $data;
    }

    private function hasColumn(string $column): bool
    {
        static $columns = [];

        if (isset($columns[$column])) {
            return $columns[$column];
        }

        $stmt = $this->db()->prepare(
            "SELECT COUNT(*)
             FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = :table
             AND COLUMN_NAME = :column"
        );
        $stmt->execute(['table' => $this->table, 'column' => $column]);
        $columns[$column] = (int) $stmt->fetchColumn() > 0;

        return $columns[$column];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare(
            "SELECT w.*, u.full_name AS assigned_agent
             FROM {$this->table} w
             JOIN users u ON u.id = w.assigned_user_id
             WHERE w.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function deleteByCampaign(string $campaign): void
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE campaign = :campaign");
        $stmt->execute(['campaign' => $campaign]);
    }

    public function deleteOneWithReports(int $id, array $user): int
    {
        if (!in_array($user['role'], ['admin', 'super_user'], true)) {
            return 0;
        }

        return $this->deleteWithReports(['id' => $id], $user);
    }

    public function deleteFilteredWithReports(array $filters, array $user): int
    {
        if (!in_array($user['role'], ['admin', 'super_user'], true)) {
            return 0;
        }

        return $this->deleteWithReports($filters, $user);
    }

    public function filter(array $filters, array $user, ?int $page = null): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $stmt = $this->db()->prepare(
            "SELECT w.*, u.full_name AS assigned_agent
             FROM {$this->table} w
             JOIN users u ON u.id = w.assigned_user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY w.id DESC" . ($page === null ? '' : ' LIMIT 51 OFFSET ' . (($page - 1) * 50))
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function assignmentSummary(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $importDateField = $this->hasColumn('imported_at') ? 'w.imported_at' : 'w.created_at';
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

    public function progressByAgent(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $stmt = $this->db()->prepare(
            "SELECT u.full_name AS label,
                    COUNT(w.id) AS total,
                    SUM(CASE WHEN w.progress_status = 'completed' THEN 1 ELSE 0 END) AS completed
             FROM {$this->table} w
             JOIN users u ON u.id = w.assigned_user_id
             WHERE " . implode(' AND ', $where) . "
             GROUP BY u.id, u.full_name
             ORDER BY total DESC, u.full_name"
        );
        $stmt->execute($params);
        return array_map(static function (array $row): array {
            $total = (int) $row['total'];
            $completed = (int) $row['completed'];
            $row['percent'] = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
            return $row;
        }, $stmt->fetchAll());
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

        if (!empty($filters['progress_status'])) {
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

        return [$where, $params];
    }

    private function deleteWithReports(array $filters, array $user): int
    {
        [$where, $params] = $this->buildWhere($filters, $user, '');
        $stmt = $this->db()->prepare(
            "SELECT id FROM {$this->table} WHERE " . implode(' AND ', $where)
        );
        $stmt->execute($params);
        $ids = array_map('intval', array_column($stmt->fetchAll(), 'id'));

        if (empty($ids)) {
            return 0;
        }

        $this->db()->beginTransaction();
        try {
            foreach (array_chunk($ids, 500) as $chunk) {
                $placeholders = implode(',', array_fill(0, count($chunk), '?'));

                $deleteReports = $this->db()->prepare("DELETE FROM reports WHERE work_item_id IN ({$placeholders})");
                $deleteReports->execute($chunk);

                $deleteItems = $this->db()->prepare("DELETE FROM {$this->table} WHERE id IN ({$placeholders})");
                $deleteItems->execute($chunk);
            }

            $this->db()->commit();
        } catch (\Throwable $exception) {
            $this->db()->rollBack();
            throw $exception;
        }

        return count($ids);
    }
}
