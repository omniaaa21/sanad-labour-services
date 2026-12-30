<?php
// POST {number, service, employee, civilId, crNumber} - INSERT.
// The submission date and the initial "Pending" status are set by the server.
require_once __DIR__ . '/db.php';
requireMethod('POST');

$data   = readJson();
$number = requireField($data, 'number');
$values = [
    $number,
    requireField($data, 'service'),
    requireField($data, 'employee'),
    requireField($data, 'civilId'),
    requireField($data, 'crNumber'),
];

try {
    $stmt = db()->prepare(
        "INSERT INTO transactions
           (transaction_number, service, employee_name, civil_id, cr_number, submission_date, status)
         VALUES (?, ?, ?, ?, ?, CURDATE(), 'Pending')"
    );
    $stmt->execute($values);
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        fail(409, 'This transaction number already exists.');
    }
    throw $e;
}

respond(201, [
    'success' => true,
    'message' => 'Transaction saved.',
    'data'    => findTransaction($number),
]);
