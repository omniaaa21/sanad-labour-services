<?php
// GET - returns every transaction, oldest first (same order as the app list).
require_once __DIR__ . '/db.php';
requireMethod('GET');

$rows = db()->query(
    'SELECT transaction_number AS number, service, employee_name AS employee,
            civil_id AS civilId, cr_number AS crNumber,
            submission_date AS date, status
       FROM transactions ORDER BY id'
)->fetchAll();

respond(200, ['success' => true, 'data' => $rows]);
