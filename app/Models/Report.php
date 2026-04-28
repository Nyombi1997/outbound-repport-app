<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Report extends Model
{
    protected string $table = 'reports';

    public function create(array $data): void
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} ({$columns}, created_at, updated_at)
             VALUES ({$placeholders}, NOW(), NOW())"
        );
        $stmt->execute($data);
    }

    public function updateReport(int $id, array $data): void
    {
        $assignments = implode(', ', array_map(fn ($key) => "{$key} = :{$key}", array_keys($data)));
        $data['id'] = $id;
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET {$assignments}, updated_at = NOW() WHERE id = :id");
        $stmt->execute($data);
    }

    public function deleteByCampaign(string $campaign): void
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE extra_column_2 = :campaign");
        $stmt->execute(['campaign' => $campaign]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare(
            "SELECT r.*, u.full_name AS agent_name_label
             FROM {$this->table} r
             JOIN users u ON u.id = r.agent_user_id
             WHERE r.id = :id LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function filter(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'r.');
        $stmt = $this->db()->prepare(
            "SELECT r.*, u.full_name AS agent_name_label
             FROM {$this->table} r
             JOIN users u ON u.id = r.agent_user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY r.call_date DESC, r.id DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function summaryByReasonCategory(array $filters, array $user): array
    {
        return $this->aggregate('reason_category', $filters, $user);
    }

    public function summaryByReasonType(array $filters, array $user): array
    {
        return $this->aggregate('reason_type', $filters, $user);
    }

    public function summaryByCallStatus(array $filters, array $user): array
    {
        return $this->aggregate('call_status', $filters, $user);
    }

    public function summaryByCampaign(array $filters, array $user): array
    {
        return $this->aggregate('extra_column_2', $filters, $user);
    }

    private function aggregate(string $field, array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user);
        $stmt = $this->db()->prepare(
            "SELECT {$field} AS label, COUNT(*) AS total
             FROM {$this->table}
             WHERE " . implode(' AND ', $where) . "
             GROUP BY {$field}
             ORDER BY total DESC, {$field}"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function buildWhere(array $filters, array $user, string $prefix = ''): array
    {
        $where = ['1 = 1'];
        $params = [];

        if ($user['role'] === 'agent') {
            $where[] = "{$prefix}agent_user_id = :agent_user_id";
            $params['agent_user_id'] = $user['id'];
        } elseif (!empty($filters['agent_user_id'])) {
            $where[] = "{$prefix}agent_user_id = :agent_user_id";
            $params['agent_user_id'] = $filters['agent_user_id'];
        }

        if (!empty($filters['year'])) {
            $where[] = "{$prefix}year = :year";
            $params['year'] = $filters['year'];
        }

        if (!empty($filters['month'])) {
            $where[] = "{$prefix}month_number = :month";
            $params['month'] = $filters['month'];
        }

        if (!empty($filters['call_date'])) {
            $where[] = "DATE({$prefix}call_date) = :call_date";
            $params['call_date'] = $filters['call_date'];
        }

        if (!empty($filters['campaign'])) {
            $where[] = "{$prefix}extra_column_2 = :campaign";
            $params['campaign'] = $filters['campaign'];
        }

        return [$where, $params];
    }
}
