<?php
// POST {number} - DELETE.
require_once __DIR__ . '/db.php';
requireMethod('POST');

$number = requireField(readJson(), 'number');
$stmt = db()->prepare('DELETE FROM transactions WHERE transaction_number = ?');
$stmt->execute([$number]);

if ($stmt->rowCount() === 0) {
    fail(404, 'Transaction not found.');
}
respond(200, ['success' => true, 'message' => 'Transaction deleted.']);
