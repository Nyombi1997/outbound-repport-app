<?php

use App\Controllers\AuthController;
use App\Controllers\CustomerController;
use App\Controllers\DashboardController;
use App\Controllers\LookupController;
use App\Controllers\ReportController;
use App\Controllers\UserController;
use App\Controllers\WorkItemController;
use App\Core\AuthMiddleware;

require_once dirname(__DIR__) . '/app/Helpers/helpers.php';

$router->get('/', [AuthController::class, 'loginForm']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

$router->get('/reports', [ReportController::class, 'index'], [AuthMiddleware::class]);
$router->get('/reports/create', [ReportController::class, 'create'], [AuthMiddleware::class]);
$router->post('/reports/store', [ReportController::class, 'store'], [AuthMiddleware::class]);
$router->get('/reports/edit', [ReportController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/reports/update', [ReportController::class, 'update'], [AuthMiddleware::class]);
$router->get('/reports/import', [ReportController::class, 'importForm'], [AuthMiddleware::class]);
$router->post('/reports/import', [ReportController::class, 'import'], [AuthMiddleware::class]);
$router->get('/reports/export', [ReportController::class, 'export'], [AuthMiddleware::class]);

$router->get('/customers', [CustomerController::class, 'index'], [AuthMiddleware::class]);
$router->get('/customers/show', [CustomerController::class, 'show'], [AuthMiddleware::class]);

$router->post('/customers/start-date', [CustomerController::class, 'updateStartDate'], [AuthMiddleware::class]);

$router->get('/work-items', [WorkItemController::class, 'index'], [AuthMiddleware::class]);
$router->get('/work-items/import', [WorkItemController::class, 'importForm'], [AuthMiddleware::class]);
$router->post('/work-items/import', [WorkItemController::class, 'import'], [AuthMiddleware::class]);
$router->get('/work-items/template', [WorkItemController::class, 'template'], [AuthMiddleware::class]);
$router->post('/work-items/delete', [WorkItemController::class, 'delete'], [AuthMiddleware::class]);
$router->post('/work-items/delete-filtered', [WorkItemController::class, 'deleteFiltered'], [AuthMiddleware::class]);

$router->get('/users', [UserController::class, 'index'], [AuthMiddleware::class]);
$router->get('/users/create', [UserController::class, 'create'], [AuthMiddleware::class]);
$router->post('/users/store', [UserController::class, 'store'], [AuthMiddleware::class]);
$router->get('/users/edit', [UserController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/users/update', [UserController::class, 'update'], [AuthMiddleware::class]);
$router->post('/users/permissions', [UserController::class, 'updatePermissions'], [AuthMiddleware::class]);
$router->post('/users/delete', [UserController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/campaigns', [LookupController::class, 'campaigns'], [AuthMiddleware::class]);
$router->post('/campaigns/store', [LookupController::class, 'storeCampaign'], [AuthMiddleware::class]);
$router->post('/campaigns/update', [LookupController::class, 'updateCampaign'], [AuthMiddleware::class]);
$router->post('/campaigns/delete', [LookupController::class, 'deleteCampaign'], [AuthMiddleware::class]);

$router->get('/lookups', [LookupController::class, 'index'], [AuthMiddleware::class]);
$router->post('/lookups/store', [LookupController::class, 'store'], [AuthMiddleware::class]);
$router->post('/lookups/update', [LookupController::class, 'update'], [AuthMiddleware::class]);
$router->post('/lookups/delete', [LookupController::class, 'delete'], [AuthMiddleware::class]);
