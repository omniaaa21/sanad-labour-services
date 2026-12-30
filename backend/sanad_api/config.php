<?php
// Database settings. The defaults match a standard XAMPP installation
// (user "root" with an empty password). Docker overrides them with
// environment variables in docker-compose.yml.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'sanad_labour_services');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
