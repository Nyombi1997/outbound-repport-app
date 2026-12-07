<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Report;
use App\Core\Database;
use App\Models\Customer;
use App\Models\Lookup;
use App\Models\User;
use DateTime;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelService
{
    public function import(string $filePath, int $importedBy): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getSheet(0);
        $rows = $sheet->toArray();

        if (count($rows) < 2) {
            return ['success' => false, 'message' => 'Le fichier Excel est vide.'];
        }

        $headers = array_map(static fn ($value) => trim((string) $value), $rows[0]);
        if (($headers[25] ?? '') === 'Colonne2') {
            $headers[25] = 'Campagne';
        }
        if (($headers[26] ?? '') === 'Colonne3') {
            unset($headers[26]);
            $headers = array_values($headers);
        }

        if ($headers !== config('reporting.import_headers')) {
            return ['success' => false, 'message' => 'Les en-têtes de la première feuille ne correspondent pas à la structure attendue.'];
        }

        $model = new Report();
        $userModel = new User();
        $customerModel = new Customer();

        foreach (array_slice($rows, 1) as $row) {
            if (trim((string) ($row[0] ?? '')) === '') {
                continue;
            }

            $callDate = DateTime::createFromFormat('d/m/Y', (string) $row[0]) ?: new DateTime((string) $row[0]);
            $agentName = trim((string) ($row[4] ?? ''));
            $agent = $agentName !== '' ? $userModel->findByFullName($agentName) : null;

            $payload = [
                'agent_user_id' => (int) ($agent['id'] ?? $importedBy),
                'call_date' => $callDate->format('Y-m-d'),
                'year' => (int) ($row[1] ?: $callDate->format('Y')),
                'month_number' => (int) ($row[2] ?: $callDate->format('n')),
                'month_label' => (string) ($row[3] ?? ''),
                'agent_name' => $agentName,
                'customer_id' => (string) ($row[5] ?? ''),
                'customer_name' => (string) ($row[6] ?? ''),
                'package_name' => (string) ($row[7] ?? ''),
                'area' => (string) ($row[8] ?? ''),
                'category' => (string) ($row[9] ?? ''),
                'month_code' => (string) ($row[10] ?? ''),
                'contact' => (string) ($row[11] ?? ''),
                'call_status' => (string) ($row[12] ?? ''),
                'channel' => (string) ($row[13] ?? ''),
                'customer_gender' => (string) ($row[14] ?? ''),
                'call_attempts' => (int) ($row[15] ?: 0),
                'month_of_churn' => (string) ($row[16] ?? ''),
                'customer_availability' => (string) ($row[17] ?? ''),
                'customer_feedback' => (string) ($row[18] ?? ''),
                'reason_category' => (string) ($row[19] ?? ''),
                'reason_type' => (string) ($row[20] ?? ''),
                'reason_type2' => (string) ($row[21] ?? ''),
                'owner_name' => (string) ($row[22] ?? ''),
                'case_reference' => (string) ($row[23] ?? ''),
                'ont_serial_number' => (string) ($row[24] ?? ''),
                'extra_column_2' => (string) ($row[25] ?? ''),
                'source' => 'excel_import',
            ];
            Database::transaction(static function () use ($model, $customerModel, $payload, $importedBy): void {
                $id = $model->create($payload);
                $customerModel->syncFromReport($payload, 'report_import', $id, $importedBy);
            });
        }

        return ['success' => true, 'message' => 'Import Excel terminé avec succès.'];
    }

    public function export(array $reports): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(config('reporting.import_headers'), null, 'A1');

        $rowNumber = 2;
        foreach ($reports as $report) {
            $sheet->fromArray([
                date('d/m/Y', strtotime($report['call_date'])),
                $report['year'],
                $report['month_number'],
                $report['month_label'],
                $report['agent_name'],
                $report['customer_id'],
                $report['customer_name'],
                $report['package_name'],
                $report['area'],
                $report['category'],
                $report['month_code'],
                $report['contact'],
                $report['call_status'],
                $report['channel'],
                $report['customer_gender'],
                $report['call_attempts'],
                $report['month_of_churn'],
                $report['customer_availability'],
                $report['customer_feedback'],
                $report['reason_category'],
                $report['reason_type'],
                $report['reason_type2'],
                $report['owner_name'],
                $report['case_reference'],
                $report['ont_serial_number'],
                $report['extra_column_2'],
            ], null, "A{$rowNumber}");
            $rowNumber++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="reports.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    }

    public function importWorkItems(string $filePath, int $assignedUserId, int $importedBy, string $campaign, string $sourceFile = ''): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getSheet(0);
        $rows = $sheet->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return ['success' => false, 'message' => 'Le fichier Excel est vide.'];
        }

        $headers = array_map(static fn ($value) => trim((string) $value), $rows[0]);
        $positions = $this->workHeaderPositions($headers);
        $expectedHeaders = config('reporting.work_item_headers');
        $missing = array_values(array_filter($expectedHeaders, static fn ($header) => !isset($positions[$header])));

        if ($missing !== []) {
            return [
                'success' => false,
                'message' => 'Le fichier est trop different du modele SQL attendu. En-têtes manquants: ' . implode(', ', $missing),
            ];
        }

        $workItem = new \App\Models\WorkItem();
        $customerModel = new Customer();
        $lookup = new Lookup();
        $columns = config('reporting.work_item_columns');
        $created = 0;
        $updated = 0;
        $ignored = 0;
        $errors = [];

        foreach (array_slice($rows, 1) as $offset => $row) {
            $lineNumber = $offset + 2;
            if ($this->isEmptyRow($row)) {
                $ignored++;
                continue;
            }

            $data = [
                'assigned_user_id' => $assignedUserId,
                'imported_by' => $importedBy,
                'campaign' => $campaign,
                'source_file' => $sourceFile !== '' ? $sourceFile : basename($filePath),
                'customer_key' => '',
                'progress_status' => 'pending',
                'imported_at' => date('Y-m-d H:i:s'),
            ];

            foreach ($columns as $header => $column) {
                $value = $row[$positions[$header]] ?? null;
                $data[$column] = in_array($column, ['start_date', 'last_top_up_expiry'], true)
                    ? $this->excelDate($value)
                    : trim((string) $value);
            }

            $data['days_since_last_top_up'] = (int) ($data['days_since_last_top_up'] ?: 0);
            if (!empty($data['gpon_plan'])) {
                $lookup->createIfMissing('package', (string) $data['gpon_plan']);
            }

            if (($data['customer_id'] ?? '') === '' && ($data['service_id'] ?? '') === '') {
                $ignored++;
                $errors[] = "Ligne {$lineNumber}: Customer ID ou Service ID obligatoire.";
                continue;
            }

            try {
                $wasUpdated = Database::transaction(static function () use ($workItem, $customerModel, $data, $importedBy): bool {
                    $existing = $workItem->findImportMatch($data['customer_id'] ?? '', $data['service_id'] ?? '');
                    if ($existing) {
                        $id = (int) $existing['id'];
                        $workItem->updateImportData($id, $data);
                    } else {
                        $id = $workItem->create($data);
                    }
                    $customerModel->syncFromWorkItem($data, $id, $importedBy);
                    return $existing !== null;
                });
                $wasUpdated ? $updated++ : $created++;
            } catch (\Throwable $exception) {
                $ignored++;
                $errors[] = "Ligne {$lineNumber}: " . $exception->getMessage();
            }
        }

        $message = "{$created} ligne(s) importée(s), {$updated} mise(s) à jour, {$ignored} ignorée(s).";
        if ($errors !== []) {
            $message .= ' Erreurs: ' . implode(' ', array_slice($errors, 0, 5));
        }

        return [
            'success' => true,
            'message' => $message,
            'count' => $created + $updated,
            'created' => $created,
            'updated' => $updated,
            'ignored' => $ignored,
            'errors' => $errors,
        ];
    }

    public function exportWorkTemplate(): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(config('reporting.work_item_headers'), null, 'A1');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="modele-base-travail.xlsx"');
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    private function workHeaderPositions(array $headers): array
    {
        $aliases = [
            'Customer Key' => ['customer key', 'customer_key'],
            'Customer ID' => ['customer id', 'customers id', 'customer_id'],
            'Customer Name' => ['customer name', 'customers name', 'customer_name'],
            'Service ID' => ['service id', 'service_id'],
            'GPONPlan' => ['gponplan', 'gpon plan', 'package'],
            'ONTSerial Number' => ['ontserial number', 'ont serial number', 'ontserialnumber'],
            'Start Date' => ['start date', 'start_date'],
            'Email Address' => ['email address', 'email_address', 'email'],
            'contactnumber' => ['contactnumber', 'contact number', 'contact'],
            'Address' => ['address', 'adresse'],
            'Last Top Up Expiry' => ['last top up expiry', 'last_top_up_expiry'],
            'Days Since Last Top Up' => ['days since last top up', 'days_since_last_top_up'],
            'Status' => ['status', 'statut'],
        ];

        $positions = [];
        foreach ($headers as $index => $header) {
            $normalized = $this->normalizeHeader((string) $header);
            foreach ($aliases as $expected => $values) {
                if (in_array($normalized, array_map([$this, 'normalizeHeader'], $values), true)) {
                    $positions[$expected] = $index;
                }
            }
        }

        return $positions;
    }

    private function normalizeHeader(string $header): string
    {
        $header = strtolower(trim($header));
        $header = preg_replace('/[^a-z0-9]+/', ' ', $header) ?? $header;
        return trim(preg_replace('/\s+/', ' ', $header) ?? $header);
    }

    private function excelDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        $value = trim((string) $value);
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y-m-d H:i:s'] as $format) {
            $date = DateTime::createFromFormat('!' . $format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }
        return null;
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
