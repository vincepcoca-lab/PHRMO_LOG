<?php
/**
 * Database Configuration File
 * Document Logbook System
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'logbook_db');
define('DB_PORT', 3306);

// Site Configuration
define('SITE_NAME', 'Document Logbook System');
define('SITE_DESCRIPTION', 'Manage and track received and released documents efficiently');
define('ITEMS_PER_PAGE', 100);

// Enable/Disable Features
define('ENABLE_SEARCH', true);
define('ENABLE_EXPORT', false);
define('ENABLE_BACKUP', false);

// Error Reporting
define('DEBUG_MODE', false);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/error.log');
}

// Create connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, '', DB_PORT);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
