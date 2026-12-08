<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\Lookup;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

require dirname(__DIR__) . '/vendor/autoload.php';

$db = Database::connection();
if ((int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn() !== 0) {
    throw new RuntimeException('Les fixtures exigent une base de test vide.');
}
$users = new User();
foreach ([
    ['Administrateur de test', 'admin', 'super_user'],
    ['Premier agent', 'first', 'agent'],
    ['Second agent', 'second', 'agent'],
    ['Responsable de test', 'responsable', 'admin'],
] as [$name, $email, $role]) {
    $users->create([
        'full_name' => $name, 'email' => $email . '@example.test', 'role' => $role,
        'password_hash' => password_hash('Fixture-only-123', PASSWORD_DEFAULT),
        'is_active' => 1, 'welcome_email_sent_at' => null,
        'permissions' => ['view_dashboard' => true, 'view_reports' => true, 'create_reports' => true,
            'edit_reports' => $email === 'first', 'export_reports' => true, 'edit_customer_start_date' => true],
    ]);
}

$lookup = new Lookup();
$lookup->create('campaign', 'Relance');
$lookup->create('campaign', 'Contrôle');
$lookup->create('package', 'Initial');
$db->exec("INSERT INTO customers (customer_id, customer_name, service_id, gpon_plan, customer_address, created_at, updated_at)
 VALUES ('CLIENT-001', 'Client synthétique', 'SERVICE-001', 'Initial', 'Adresse initiale', NOW(), NOW()),
        ('CLIENT-002', 'Client à transférer', 'SERVICE-002', 'Initial', 'Adresse test', NOW(), NOW())");
$seed = $db->prepare('INSERT INTO customers (customer_id, customer_name, created_at, updated_at) VALUES (?, ?, NOW(), NOW())');
for ($id = 1; $id <= 51; $id++) {
    $seed->execute(['BULK-' . $id, 'Client de pagination']);
}

$folder = $argv[1];
foreach ([
    'initial.xlsx' => [
        ['CLIENT-001', 'Client synthétique', 'SERVICE-001', 'Évolué', '', '2021-01-01', '', '0812345678', 'Adresse actualisée', '2027-01-01', '12', 'Actif'],
        ['CLIENT-003', 'Nouveau client', 'SERVICE-003', 'Initial', '', '', '', '', 'Adresse test'],
    ],
    'blank.xlsx' => [['CLIENT-001', '', '', '', '', '2023-01-01']],
    'followup.xlsx' => [['CLIENT-001', '', '', 'Suivi', '', '', '', '', 'Adresse du suivi']],
] as $name => $rows) {
    $book = new Spreadsheet();
    $book->getActiveSheet()->fromArray(array_merge([config('reporting.work_item_headers')], $rows));
    IOFactory::createWriter($book, 'Xlsx')->save($folder . '/' . $name);
}
