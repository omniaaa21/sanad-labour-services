<?php
// GET - confirms that Apache, PHP and MySQL are connected.
require_once __DIR__ . '/db.php';
requireMethod('GET');

$count = (int) db()->query('SELECT COUNT(*) FROM transactions')->fetchColumn();
respond(200, [
    'success'      => true,
    'message'      => 'API and database are connected.',
    'database'     => DB_NAME,
    'transactions' => $count,
]);
