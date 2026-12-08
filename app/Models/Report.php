<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Report extends Model
{
    public const MAX_CALL_ATTEMPTS = 2147483647;

    protected string $table = 'reports';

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

    public function updateReport(int $id, array $data): void
    {
        $assignments = implode(', ', array_map(fn ($key) => "{$key} = :{$key}", array_keys($data)));
        $data['id'] = $id;
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET {$assignments}, updated_at = NOW() WHERE id = :id");
        $stmt->execute($data);
    }

    public function find(int $id, array $user): ?array
    {
        [$where, $params] = $this->buildWhere([], $user, 'r.');
        $where[] = 'r.id = :id';
        $stmt = $this->db()->prepare(
            "SELECT r.*, u.full_name AS agent_name_label, w.customer_address AS work_item_customer_address
             FROM {$this->table} r
             JOIN users u ON u.id = r.agent_user_id
             LEFT JOIN work_items w ON w.id = r.work_item_id
             WHERE " . implode(' AND ', $where) . " LIMIT 1"
        );
        $stmt->execute($params + ['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function filter(array $filters, array $user, ?int $page = null, int $pageSize = 50): array
    {
        [$where, $params] = $this->buildWhere($filters, $user, 'r.');
        $stmt = $this->db()->prepare(
            "SELECT r.*, u.full_name AS agent_name_label
             FROM {$this->table} r
             JOIN users u ON u.id = r.agent_user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY r.call_date DESC, r.id DESC" . ($page === null ? '' : ' LIMIT ' . ($pageSize + 1) . ' OFFSET ' . (($page - 1) * $pageSize))
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countFiltered(array $filters, array $user): int
    {
        [$where, $params] = $this->buildWhere($filters, $user);
        $stmt = $this->db()->prepare('SELECT COUNT(*) FROM reports WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function agentMetrics(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user);
        $stmt = $this->db()->prepare(
            'SELECT agent_user_id, COUNT(*) AS total, MAX(created_at) AS last_report FROM reports WHERE ' .
            implode(' AND ', $where) . ' GROUP BY agent_user_id'
        );
        $stmt->execute($params);
        return array_column($stmt->fetchAll(), null, 'agent_user_id');
    }

    public function satisfactionTrend(array $filters, array $user): array
    {
        [$where, $params] = $this->buildWhere($filters, $user);
        $stmt = $this->db()->prepare(
            "SELECT DATE_FORMAT(call_date, '%Y-%m') AS label, COUNT(*) AS total,
                    ROUND(AVG(satisfaction_level), 2) AS average
             FROM reports WHERE satisfaction_level IS NOT NULL AND " . implode(' AND ', $where) .
            " GROUP BY label ORDER BY label"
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

    public function summaryByRecurringReasons(array $filters, array $user): array
    {
        $totals = [];
        foreach (array_merge($this->aggregate('reason_type', $filters, $user), $this->aggregate('reason_type2', $filters, $user)) as $row) {
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $totals[$label] = ($totals[$label] ?? 0) + (int) $row['total'];
        }

        arsort($totals);

        return array_map(
            static fn (string $label, int $total): array => ['label' => $label, 'total' => $total],
            array_keys($totals),
            array_values($totals)
        );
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
            $where[] = "{$prefix}call_date = :call_date";
            $params['call_date'] = $filters['call_date'];
        }

        if (!empty($filters['campaign'])) {
            $where[] = "{$prefix}extra_column_2 = :campaign";
            $params['campaign'] = $filters['campaign'];
        }

        return [$where, $params];
    }
}
