<?php
// POST {number, service, employee, civilId, crNumber} - UPDATE of the details.
// Ready for a future Edit screen; the current app has no button that calls it.
require_once __DIR__ . '/db.php';
requireMethod('POST');

$data   = readJson();
$number = requireField($data, 'number');
$values = [
    requireField($data, 'service'),
    requireField($data, 'employee'),
    requireField($data, 'civilId'),
    requireField($data, 'crNumber'),
    $number,
];

if (findTransaction($number) === null) {
    fail(404, 'Transaction not found.');
}

$stmt = db()->prepare(
    'UPDATE transactions
        SET service = ?, employee_name = ?, civil_id = ?, cr_number = ?
      WHERE transaction_number = ?'
);
$stmt->execute($values);

respond(200, [
    'success' => true,
    'message' => 'Transaction updated.',
    'data'    => findTransaction($number),
]);
