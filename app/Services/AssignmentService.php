<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Customer;
use App\Models\Lookup;
use App\Models\User;
use App\Models\WorkItem;
use DomainException;

class AssignmentService
{
    public function validateAgent(int $agent): void
    {
        $user = (new User())->findById($agent);
        if (!$user || $user['role'] !== 'agent' || !$user['is_active']) {
            throw new DomainException('Sélectionnez un agent actif.');
        }
    }

    public function destination(int $agent, string $campaign): string
    {
        $this->validateAgent($agent);
        $lookup = (new Lookup())->findByTypeValue('campaign', $campaign);
        if (!$lookup) {
            throw new DomainException('Sélectionnez une campagne valide.');
        }
        return $lookup['value'];
    }

    public function assign(string $customerId, int $agent, string $campaign, int $author, bool $transfer,
        ?array $import = null, ?int $expectedItem = null): bool
    {
        return Database::transaction(static function () use ($customerId, $agent, $campaign, $author, $transfer, $import, $expectedItem): bool {
            $db = Database::connection();
            $customers = new Customer();
            $items = new WorkItem();
            if ($import !== null) {
                $db->prepare('INSERT INTO customers (customer_id, created_at, updated_at) VALUES (?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE id = id')->execute([$customerId]);
            }
            $stmt = $db->prepare('SELECT * FROM customers WHERE customer_id = ? FOR UPDATE');
            $stmt->execute([$customerId]);
            $before = $stmt->fetch();
            if (!$before) {
                throw new DomainException('Client introuvable.');
            }
            $customerId = $before['customer_id'];
            $stmt = $db->prepare('SELECT id, assigned_user_id FROM work_items
                WHERE pending_customer_id = ? AND campaign = ? FOR UPDATE');
            $stmt->execute([$customerId, $campaign]);
            $pending = $stmt->fetch();
            if ($expectedItem !== null && (int) ($pending['id'] ?? 0) !== $expectedItem) {
                throw new DomainException('Cette tâche n’est plus en attente.');
            }

            $previousAgent = null;
            $previousItemId = null;
            if ($pending && (int) $pending['assigned_user_id'] !== $agent) {
                if (!$transfer) {
                    $name = (new User())->findById((int) $pending['assigned_user_id'])['full_name'] ?? 'un autre agent';
                    throw new DomainException("Le client {$customerId} est déjà affecté à {$name} pour cette campagne. Confirmez la réaffectation pour poursuivre.");
                }
                $db->prepare("UPDATE work_items SET progress_status = 'reassigned', updated_at = NOW() WHERE id = ?")
                    ->execute([$pending['id']]);
                $previousAgent = (int) $pending['assigned_user_id'];
                $previousItemId = (int) $pending['id'];
                $pending = false;
            }

            $id = $pending ? (int) $pending['id'] : $items->create([
                'customer_id' => $customerId, 'assigned_user_id' => $agent,
                'campaign' => $campaign, 'imported_by' => $author,
                'source_file' => $import['source_file'] ?? null,
            ]);
            $context = ['campaign' => $campaign, 'assigned_user_id' => $agent];
            if ($import !== null) {
                $customers->syncFromWorkItem($import + $context, $id, $author, 'work_item_import', false);
                $stmt = $db->prepare('SELECT * FROM customers WHERE customer_id = ?');
                $stmt->execute([$customerId]);
                $current = $stmt->fetch();
                $snapshot = array_intersect_key($current, array_flip(Customer::PROFILE_FIELDS));
                $changes = [];
                foreach ($snapshot as $field => $value) {
                    if ((string) $before[$field] !== (string) $value) {
                        $changes[$field] = ['before' => $before[$field], 'after' => $value];
                    }
                }
                $customers->addHistory($customerId, 'work_item_import', $id, null, $author,
                    $context + $snapshot + ['source_file' => $import['source_file'], 'changes' => $changes]);
                if (!empty($current['gpon_plan'])) {
                    (new Lookup())->createIfMissing('package', $current['gpon_plan']);
                }
                $before = $current;
            }
            if (!$pending) {
                $customers->addHistory($customerId, $previousAgent === null ? 'assignment' : 'reassignment',
                    $id, null, $author, $context + [
                        'previous_agent_id' => $previousAgent,
                        'source_file' => $import['source_file'] ?? null,
                        'previous_work_item_id' => $previousItemId,
                        'snapshot' => array_intersect_key($before, array_flip(Customer::PROFILE_FIELDS)),
                    ]);
            }
            return !$pending;
        });
    }
}
