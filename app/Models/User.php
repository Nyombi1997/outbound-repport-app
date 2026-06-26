<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE email = :email{$this->notDeletedSql()} LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch() ?: null;
        if (!$user) {
            return null;
        }

        $user['permissions'] = $this->permissions((int) $user['id']);
        return $user;
    }

    public function findByFullName(string $fullName): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE full_name = :full_name{$this->notDeletedSql()} LIMIT 1");
        $stmt->execute(['full_name' => $fullName]);
        $user = $stmt->fetch() ?: null;
        if (!$user) {
            return null;
        }

        $user['permissions'] = $this->permissions((int) $user['id']);
        return $user;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = :id{$this->notDeletedSql()} LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch() ?: null;
        if (!$user) {
            return null;
        }

        $user['permissions'] = $this->permissions((int) $user['id']);
        return $user;
    }

    public function allVisibleFor(array $currentUser): array
    {
        if ($currentUser['role'] === 'super_user') {
            $where = $this->hasDeletedAtColumn() ? 'WHERE deleted_at IS NULL ' : '';
            $rows = $this->db()->query("SELECT * FROM {$this->table} {$where}ORDER BY created_at DESC, id DESC")->fetchAll();
            return array_map(fn ($row) => $row + ['permissions' => $this->permissions((int) $row['id'])], $rows);
        }

        if ($currentUser['role'] === 'admin') {
            $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE (role = 'agent' OR id = :id){$this->notDeletedSql()} ORDER BY created_at DESC, id DESC");
            $stmt->execute(['id' => $currentUser['id']]);
            $rows = $stmt->fetchAll();
            return array_map(fn ($row) => $row + ['permissions' => $this->permissions((int) $row['id'])], $rows);
        }

        return [$currentUser + ['permissions' => $this->permissions((int) $currentUser['id'])]];
    }

    public function agentsVisibleFor(array $currentUser): array
    {
        if ($currentUser['role'] === 'agent') {
            return [$currentUser + ['permissions' => $this->permissions((int) $currentUser['id'])]];
        }

        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE role = 'agent'{$this->notDeletedSql()} ORDER BY full_name");
        $stmt->execute();
        $rows = $stmt->fetchAll();

        return array_map(fn ($row) => $row + ['permissions' => $this->permissions((int) $row['id'])], $rows);
    }

    public function create(array $data): int
    {
        $permissions = $data['permissions'] ?? $this->defaultPermissions($data['role']);
        unset($data['permissions']);

        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} (full_name, email, password_hash, role, is_active, welcome_email_sent_at, created_at, updated_at)
             VALUES (:full_name, :email, :password_hash, :role, :is_active, :welcome_email_sent_at, NOW(), NOW())"
        );
        $stmt->execute($data);
        $userId = (int) $this->db()->lastInsertId();
        $this->syncPermissions($userId, $permissions);
        return $userId;
    }

    public function updateUser(int $userId, array $data): void
    {
        $permissions = $data['permissions'] ?? null;
        unset($data['permissions']);

        $assignments = [
            'full_name = :full_name',
            'email = :email',
            'role = :role',
            'is_active = :is_active',
        ];

        if (!empty($data['password_hash'])) {
            $assignments[] = 'password_hash = :password_hash';
        } else {
            unset($data['password_hash']);
        }

        $data['id'] = $userId;
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET " . implode(', ', $assignments) . ", updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute($data);

        if (is_array($permissions)) {
            $this->syncPermissions($userId, $permissions);
        }
    }

    public function markWelcomeEmailSent(int $userId): void
    {
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET welcome_email_sent_at = NOW(), updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['id' => $userId]);
    }

    public function markFirstLogin(int $userId): void
    {
        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET first_login_at = COALESCE(first_login_at, NOW()), updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['id' => $userId]);
    }

    public function softDelete(int $userId): void
    {
        if (!$this->hasDeletedAtColumn()) {
            $stmt = $this->db()->prepare(
                "UPDATE {$this->table}
                 SET is_active = 0, updated_at = NOW()
                 WHERE id = :id"
            );
            $stmt->execute(['id' => $userId]);
            return;
        }

        $stmt = $this->db()->prepare(
            "UPDATE {$this->table}
             SET is_active = 0, deleted_at = NOW(), updated_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['id' => $userId]);
    }

    public function syncPermissions(int $userId, array $permissions): void
    {
        $this->db()->prepare("DELETE FROM user_permissions WHERE user_id = :user_id")->execute(['user_id' => $userId]);

        $stmt = $this->db()->prepare(
            "INSERT INTO user_permissions (user_id, permission_key, is_allowed, created_at, updated_at)
             VALUES (:user_id, :permission_key, :is_allowed, NOW(), NOW())"
        );

        foreach ($permissions as $key => $allowed) {
            $stmt->execute([
                'user_id' => $userId,
                'permission_key' => $key,
                'is_allowed' => $allowed ? 1 : 0,
            ]);
        }
    }

    public function permissions(int $userId): array
    {
        $stmt = $this->db()->prepare("SELECT permission_key, is_allowed FROM user_permissions WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $permissions = [];
        foreach ($rows as $row) {
            $permissions[$row['permission_key']] = (bool) $row['is_allowed'];
        }

        return $permissions;
    }

    private function notDeletedSql(): string
    {
        return $this->hasDeletedAtColumn() ? ' AND deleted_at IS NULL' : '';
    }

    private function hasDeletedAtColumn(): bool
    {
        static $exists = null;

        if ($exists !== null) {
            return $exists;
        }

        $stmt = $this->db()->prepare(
            "SELECT COUNT(*)
             FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = :table
             AND COLUMN_NAME = 'deleted_at'"
        );
        $stmt->execute(['table' => $this->table]);
        $exists = (int) $stmt->fetchColumn() > 0;

        return $exists;
    }

    public function defaultPermissions(string $role): array
    {
        if ($role === 'agent') {
            return [
                'view_dashboard' => true,
                'view_reports' => true,
                'create_reports' => true,
                'edit_reports' => true,
                'export_reports' => true,
            ];
        }

        return [
            'view_dashboard' => true,
            'view_reports' => true,
            'create_reports' => true,
            'edit_reports' => true,
            'export_reports' => true,
            'manage_users' => true,
            'import_reports' => true,
            'manage_lookups' => $role === 'super_user',
        ];
    }
}
