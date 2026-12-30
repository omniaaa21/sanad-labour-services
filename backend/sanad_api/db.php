<?php
// Shared by every endpoint: headers, JSON helpers and the PDO connection.
require_once __DIR__ . '/config.php';

const STATUSES = ['Pending', 'Approved', 'Rejected', 'Completed', 'Need More Documents'];

// Maximum length of each text field, matching the table columns.
const FIELD_LIMITS = [
    'number'   => 30,
    'service'  => 60,
    'employee' => 100,
    'civilId'  => 20,
    'crNumber' => 20,
];

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
// Lets the Flutter web build (served from another port) call the API.
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function respond($code, $body)
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail($code, $message)
{
    respond($code, ['success' => false, 'message' => $message]);
}

function requireMethod($method)
{
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method . ', OPTIONS');
        fail(405, "Use $method for this endpoint.");
    }
}

function readJson()
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        fail(400, 'The request body must be valid JSON.');
    }
    return $data;
}

// Returns a trimmed, non-empty value or stops with a validation error.
function requireField($data, $name)
{
    $value = isset($data[$name]) && is_scalar($data[$name]) ? trim((string) $data[$name]) : '';
    if ($value === '') {
        fail(422, "Field '$name' is required.");
    }
    if (isset(FIELD_LIMITS[$name]) && mb_strlen($value) > FIELD_LIMITS[$name]) {
        fail(422, "Field '$name' is too long (maximum " . FIELD_LIMITS[$name] . ' characters).');
    }
    return $value;
}

function requireStatus($data)
{
    $status = requireField($data, 'status');
    if (!in_array($status, STATUSES, true)) {
        fail(422, 'Unknown status.');
    }
    return $status;
}

function db()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// The keys are the same ones main.dart already used for its in-memory list.
function findTransaction($number)
{
    $stmt = db()->prepare(
        'SELECT transaction_number AS number, service, employee_name AS employee,
                civil_id AS civilId, cr_number AS crNumber,
                submission_date AS date, status
           FROM transactions WHERE transaction_number = ?'
    );
    $stmt->execute([$number]);
    return $stmt->fetch() ?: null;
}

// Any database problem becomes a JSON error; details go to the PHP error log.
set_exception_handler(function ($e) {
    error_log($e->getMessage());
    if ($e instanceof PDOException) {
        fail(500, 'Database error. Check that MySQL is running and the SQL file was imported.');
    }
    fail(500, 'Server error.');
});
