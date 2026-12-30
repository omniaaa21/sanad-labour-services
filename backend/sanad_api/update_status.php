<?php
// POST {number, status} - UPDATE of the status only (Admin Dashboard dropdown).
require_once __DIR__ . '/db.php';
requireMethod('POST');

$data   = readJson();
$number = requireField($data, 'number');
$status = requireStatus($data);

if (findTransaction($number) === null) {
    fail(404, 'Transaction not found.');
}

$stmt = db()->prepare('UPDATE transactions SET status = ? WHERE transaction_number = ?');
$stmt->execute([$status, $number]);

respond(200, [
    'success' => true,
    'message' => 'Status updated.',
    'data'    => findTransaction($number),
]);
