<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Report;
use App\Models\User;
use DateTime;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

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

        if ($headers !== config('reporting.import_headers')) {
            return ['success' => false, 'message' => 'Les entetes de la premiere feuille ne correspondent pas a la structure attendue.'];
        }

        $model = new Report();
        $userModel = new User();

        foreach (array_slice($rows, 1) as $row) {
            if (trim((string) ($row[0] ?? '')) === '') {
                continue;
            }

            $callDate = DateTime::createFromFormat('d/m/Y', (string) $row[0]) ?: new DateTime((string) $row[0]);
            $agentName = trim((string) ($row[4] ?? ''));
            $agent = $agentName !== '' ? $userModel->findByFullName($agentName) : null;

            $model->create([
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
                'extra_column_3' => (string) ($row[26] ?? ''),
                'source' => 'excel_import',
            ]);
        }

        return ['success' => true, 'message' => 'Import Excel termine avec succes.'];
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
                $report['extra_column_3'],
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
}
