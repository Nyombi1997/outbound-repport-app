<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;

class CustomerLifetime
{
    public const SATISFACTION = [
        0 => 'Non renseigné',
        1 => 'Très insatisfait',
        2 => 'Insatisfait',
        3 => 'Neutre',
        4 => 'Satisfait',
        5 => 'Très satisfait',
    ];

    public const TYPES = [
        'start' => 'Début de la relation',
        'first_seen' => 'Première présence dans le système',
        'assignment' => 'Affectation',
        'reassignment' => 'Réaffectation',
        'import' => 'Importation du client',
        'report' => 'Rapport',
        'package' => 'Changement de package',
        'status' => 'Changement de statut',
        'satisfaction' => 'Évolution de l’appréciation',
        'case' => 'Dossier client',
        'complaint' => 'Réclamation',
        'profile' => 'Modification des informations',
        'expiry' => 'Modification de l’échéance',
        'correction' => 'Correction de la date de début',
    ];

    private const FIELDS = [
        'gpon_plan' => ['package', 'Package'],
        'customer_status' => ['status', 'Statut du client'],
        'last_top_up_expiry' => ['expiry', 'Échéance de l’abonnement'],
        'customer_name' => ['profile', 'Nom du client'],
        'service_id' => ['profile', 'Identifiant du service'],
        'ont_serial_number' => ['profile', 'Numéro de série ONT'],
        'contact_number' => ['profile', 'Téléphone'],
        'email_address' => ['profile', 'Adresse e-mail'],
        'customer_address' => ['profile', 'Adresse'],
        'days_since_last_top_up' => ['profile', 'Jours depuis la dernière recharge'],
        'customer_key' => ['profile', 'Référence client'],
        'start_date' => ['profile', 'Date de début importée'],
    ];

    public static function validDate(mixed $value, bool $allowFuture = false): ?string
    {
        if (!is_string($value) || !preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $value)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value && ($allowFuture || $value <= date('Y-m-d'))
            ? $value : null;
    }

    public function events(array $history, array $items, array $reports, ?string $start, ?string $firstSeen = null): array
    {
        $events = [];
        $add = static function (string $type, string $date, array $context = [], array $details = []) use (&$events): void {
            if (self::validDate(substr($date, 0, 10)) !== null) {
                $events[] = ['type' => $type, 'date' => $date, 'details' => $details] + $context + [
                    'campaign' => '', 'agent' => '', 'agent_label' => '', 'level' => '', 'status' => '',
                ];
            }
        };
        if ($start) {
            $add('start', $start);
        }

        if ($firstSeen) {
            $add('first_seen', $firstSeen, [], ['Source' => 'Date de création de la fiche']);
        }

        $imports = [];
        $assignments = [];
        $snapshot = [];
        $importAgents = array_column($items, 'assigned_agent', 'assigned_user_id');
        $reportSnapshots = [];
        foreach ($history as $row) {
            $data = json_decode((string) $row['payload_json'], true) ?: [];
            $date = $row['created_at'];
            if ($row['source'] === 'start_date_correction') {
                $add('correction', $date, [], [
                    'Ancienne date' => $data['before'] ?? '',
                    'Nouvelle date' => $data['after'] ?? '',
                    'Modifié par' => $row['created_by_name'],
                ]);
                continue;
            }
            if ($row['report_id'] !== null) {
                $id = (int) $row['report_id'];
                $previous = $reportSnapshots[$id] ?? [];
                if ($previous && ($previous['satisfaction_level'] ?? null) !== ($data['satisfaction_level'] ?? null)) {
                    $add('satisfaction', $date, [
                        'agent' => (string) $row['report_agent_id'],
                        'campaign' => (string) ($data['extra_column_2'] ?? ''),
                        'level' => (string) ($data['satisfaction_level'] ?? 0),
                    ], [
                        'Ancien niveau' => self::SATISFACTION[$previous['satisfaction_level'] ?? 0],
                        'Nouveau niveau' => self::SATISFACTION[$data['satisfaction_level'] ?? 0],
                        'Source' => 'Modification du rapport',
                        'Modifié par' => $row['created_by_name'],
                    ]);
                }
                $reportSnapshots[$id] = $data + $previous;
                continue;
            }
            if (in_array($row['source'], ['assignment', 'reassignment'], true)) {
                $assignments[(int) $row['work_item_id']] = true;
                $add($row['source'], $date, [
                    'campaign' => (string) ($data['campaign'] ?? ''),
                    'agent' => (string) ($data['assigned_user_id'] ?? ''),
                    'agent_label' => $importAgents[$data['assigned_user_id'] ?? ''] ?? '',
                ], [
                    'Source' => empty($data['source_file']) ? 'Gestion des affectations' : 'Importation Excel',
                    'Effectuée par' => $row['created_by_name'],
                    'Ancien agent' => $importAgents[$data['previous_agent_id'] ?? ''] ?? '',
                ]);
                continue;
            }
            if ($row['source'] !== 'work_item_import') {
                continue;
            }
            $context = [
                'campaign' => (string) ($data['campaign'] ?? ''),
                'agent' => (string) ($data['assigned_user_id'] ?? ''),
                'status' => (string) ($data['customer_status'] ?? ''),
                'agent_label' => $importAgents[$data['assigned_user_id'] ?? ''] ?? '',
            ];
            $add('import', $date, $context, [
                'Fichier' => $data['source_file'] ?? '',
                'Importé par' => $row['created_by_name'],
            ]);
            $imports[(int) $row['work_item_id']] = true;
            foreach (self::FIELDS as $field => [$type, $label]) {
                if (!array_key_exists($field, $data)) {
                    continue;
                }
                $value = (string) $data[$field];
                if ($field === 'start_date' && self::validDate($value) === null) {
                    continue;
                }
                $change = $data['changes'][$field] ?? null;
                if ($change !== null || (!isset($data['changes']) && array_key_exists($field, $snapshot) && $value !== $snapshot[$field])) {
                    $add($type, $date, $context, [
                        'Champ' => $label, 'Ancienne valeur' => $change !== null ? $change['before'] : $snapshot[$field],
                        'Modifié par' => $row['created_by_name'],
                        'Nouvelle valeur' => $value, 'Source' => 'Importation du client',
                    ]);
                }
                $snapshot[$field] = $value;
            }
        }

        foreach ($items as $item) {
            if (!isset($assignments[(int) $item['id']])) {
                $add('assignment', $item['created_at'], [
                    'campaign' => $item['campaign'], 'agent' => (string) $item['assigned_user_id'],
                    'agent_label' => $item['assigned_agent'],
                ], ['Effectuée par' => $item['assignment_author'] ?? '']);
            }
            if (!isset($imports[(int) $item['id']]) && !empty($item['source_file'])) {
                $add('import', $item['imported_at'] ?? $item['created_at'], [
                    'campaign' => $item['campaign'],
                    'agent' => (string) $item['assigned_user_id'],
                    'agent_label' => $item['assigned_agent'],
                    'status' => (string) $item['customer_status'],
                ], ['Fichier' => $item['source_file']]);
            }
        }

        $previousLevel = null;
        $previousPackage = null;
        foreach (array_reverse($reports) as $report) {
            $level = (int) ($report['satisfaction_level'] ?? 0);
            $context = [
                'campaign' => (string) $report['extra_column_2'],
                'agent' => (string) $report['agent_user_id'],
                'agent_label' => $report['agent_name_label'],
                'level' => (string) $level,
            ];
            $context['status'] = (string) ($reportSnapshots[(int) $report['id']]['customer_status'] ?? '');
            $date = $report['call_date'];
            $add('report', $date, $context, [
                'Nom du client' => $report['customer_name'],
                'Package' => $report['package_name'],
                'Adresse au moment du rapport' => $report['extra_column_3'],
                'Contact' => $report['contact'],
                'Statut de l’appel' => $report['call_status'],
                'Catégorie du motif' => $report['reason_category'],
                'Motif complémentaire' => $report['reason_type2'],
                'Motif' => $report['reason_type'],
                'Commentaire' => $report['customer_feedback'],
                'Appréciation' => self::SATISFACTION[$level],
                'Source' => $report['source'] === 'excel_import' ? 'Importation Excel' : 'Saisie agent',
            ]);
            $explicitComplaint = preg_match('/^(?:réclamations?|reclamations?|plaintes?|complaints?)\b/iu',
                (string) $report['reason_category']) || preg_match('/^(?:réclamations?|reclamations?|plaintes?|complaints?)\b/iu',
                (string) $report['reason_type']);
            if ($explicitComplaint || !empty($report['case_reference'])) {
                $add($explicitComplaint ? 'complaint' : 'case', $date, $context, [
                    'Référence' => $report['case_reference'], 'Motif' => $report['reason_type'],
                ]);
            }
            if ($level !== 0) {
                if ($previousLevel !== null && $level !== $previousLevel) {
                    $add('satisfaction', $date, $context, [
                        'Ancien niveau' => self::SATISFACTION[$previousLevel],
                        'Nouveau niveau' => self::SATISFACTION[$level],
                        'Source' => 'Rapport',
                    ]);
                }
                $previousLevel = $level;
            }
            $package = trim((string) $report['package_name']);
            if ($package !== '') {
                if ($previousPackage !== null && $package !== $previousPackage) {
                    $add('package', $date, $context, [
                        'Ancien package' => $previousPackage, 'Nouveau package' => $package, 'Source' => 'Rapport',
                    ]);
                }
                $previousPackage = $package;
            }
        }

        usort($events, static fn (array $a, array $b): int => $a['date'] <=> $b['date']);
        return $events;
    }

    public function filter(array $events, array $filters, DateTimeImmutable $today): array
    {
        $from = match ($filters['period']) {
            '30' => $today->modify('-29 days')->format('Y-m-d'),
            '3', '6', '12' => $today->modify('-' . $filters['period'] . ' months')->format('Y-m-d'),
            'custom' => self::validDate($filters['from'], true) ?? '',
            default => '',
        };
        $to = $filters['period'] === 'custom' ? self::validDate($filters['to'], true) : null;
        return array_values(array_filter($events, static function (array $event) use ($filters, $from, $to): bool {
            $day = substr($event['date'], 0, 10);
            if ($day < $from || ($to !== null && $day > $to)) {
                return false;
            }
            foreach (['type', 'campaign', 'agent', 'level', 'status'] as $key) {
                if ($filters[$key] !== '' && $filters[$key] !== $event[$key]) {
                    return false;
                }
            }
            return true;
        }));
    }
}
