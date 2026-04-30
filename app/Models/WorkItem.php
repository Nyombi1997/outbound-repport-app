<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class WorkItem extends Model
{
    protected string $table = 'work_items';

    public function create(array $data): void
    {
        if (array_key_exists('customer_key', $data) && !$this->hasColumn('customer_key')) {
            unset($data['customer_key']);
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} ({$columns}, created_at, updated_at)
             VALUES ({$placeholders}, NOW(), NOW())"
        );
        $stmt->execute($data);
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

    public function filter(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'w.');
        $stmt = $this->db()->prepare(
            "SELECT w.*, u.full_name AS assigned_agent
             FROM {$this->table} w
             JOIN users u ON u.id = w.assigned_user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY w.id DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function markCompleted(int $id): void
    {
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET progress_status = 'completed', completed_at = COALESCE(completed_at, NOW()), updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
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

        return [$where, $params];
    }
}
