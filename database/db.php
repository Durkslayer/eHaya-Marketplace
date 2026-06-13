<?php
// This is a database connection and helper functions file for the eHaya Marketplace application.
//
// For local XAMPP, use the default values below.
// For InfinityFree, replace these values with the assigned MySQL host, username, password and database name.

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}

if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'ehaya_db');
}

// Example InfinityFree values:
// define('DB_HOST', 'sql123.infinityfree.com');
// define('DB_USER', 'ifp_1234567');
// define('DB_PASS', 'your_password_here');
// define('DB_NAME', 'ifp_1234567_ehaya_db');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function db_connect() {
    // This function opens a database connection once per request and keeps it available for all helpers
    static $connection;

    if (!isset($connection)) {
        mysqli_report(MYSQLI_REPORT_OFF);
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($connection->connect_error && DB_USER === 'root' && DB_PASS === '') {
            $fallback = new mysqli(DB_HOST, DB_USER, 'root', DB_NAME);
            if (!$fallback->connect_error) {
                $connection = $fallback;
            }
        }

        if ($connection->connect_error) {
            die('Database connection failed: ' . $connection->connect_error);
        }
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}

function query($sql) {
    // This function runs SQL queries using the shared database connection
    return db_connect()->query($sql);
}

function fetch_all($result) {
    // This function fetches all rows from a query result
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetch_one($result) {
    // This function fetches a single row from a query result
    return $result && $result->num_rows ? $result->fetch_assoc() : null;
}

function escape($value) {
    // This function escapes values before putting them into SQL queries to reduce SQL injection risk
    return db_connect()->real_escape_string(trim($value));
}

function sanitize($value) {
    // This function sanitizes text before showing it in HTML so user input is safer
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function old($name) {
    return isset($_POST[$name]) ? sanitize($_POST[$name]) : '';
}

function format_price($amount) {
    return 'R ' . number_format((float)$amount, 2, '.', ',');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function flash_message($message = null) {
    if ($message !== null) {
        $_SESSION['flash_message'] = $message;
        return null;
    }

    if (!empty($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }

    return null;
}
