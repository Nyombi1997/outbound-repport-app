<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Lookup extends Model
{
    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM lookups WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function all(string $type): array
    {
        $stmt = $this->db()->prepare("SELECT * FROM lookups WHERE type = :type ORDER BY label");
        $stmt->execute(['type' => $type]);
        return $stmt->fetchAll();
    }

    public function findByTypeValue(string $type, string $value): ?array
    {
        $stmt = $this->db()->prepare(
            "SELECT * FROM lookups
             WHERE type = :type AND LOWER(value) = LOWER(:value)
             LIMIT 1"
        );
        $stmt->execute(['type' => $type, 'value' => $value]);
        return $stmt->fetch() ?: null;
    }

    public function groupedReasonTypes(): array
    {
        $rows = $this->db()->query("SELECT * FROM lookups WHERE type = 'reason_type' ORDER BY parent_value, label")->fetchAll();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['parent_value']][] = $row;
        }
        return $grouped;
    }

    public function create(string $type, string $value, ?string $parent = null): void
    {
        $stmt = $this->db()->prepare(
            "INSERT INTO lookups (type, value, label, parent_value, created_at, updated_at)
             VALUES (:type, :value, :label, :parent_value, NOW(), NOW())"
        );
        $stmt->execute([
            'type' => $type,
            'value' => $value,
            'label' => $value,
            'parent_value' => $parent,
        ]);
    }

    public function createIfMissing(string $type, string $value, ?string $parent = null): bool
    {
        $value = trim($value);
        if ($value === '' || $this->findByTypeValue($type, $value)) {
            return false;
        }

        $this->create($type, $value, $parent);
        return true;
    }

    public function update(int $id, string $value, ?string $parent = null): void
    {
        $stmt = $this->db()->prepare(
            "UPDATE lookups
             SET value = :value, label = :label, parent_value = :parent_value, updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute([
            'id' => $id,
            'value' => $value,
            'label' => $value,
            'parent_value' => $parent,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db()->prepare("DELETE FROM lookups WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
