<?php
/**
 * Document Logbook System - Status & Diagnostic Page
 * This page helps verify that the system is properly installed and configured
 */

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Logbook System - Diagnostics</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .header p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .status-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .status-section h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .status-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .status-item:last-child {
            border-bottom: none;
        }

        .status-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: #2c3e50;
        }

        .status-value {
            text-align: right;
            font-size: 14px;
        }

        .status-ok {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            background: #d4edda;
            color: #155724;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-ok i {
            font-size: 14px;
        }

        .status-warning {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-error {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-icon {
            font-size: 16px;
            color: #2c3e50;
            min-width: 20px;
            text-align: center;
        }

        .overall-status {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .overall-status h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: white;
        }

        .overall-status p {
            font-size: 14px;
            opacity: 0.9;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-secondary {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .btn-secondary:hover {
            background: #bdc3c7;
        }

        .code-block {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            overflow-x: auto;
            margin: 15px 0;
            border-left: 3px solid #3498db;
        }

        .footer {
            text-align: center;
            color: white;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .status-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .status-value {
                text-align: left;
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Overall Status -->
        <?php
            $issues = array();
            $warnings = array();
            
            // PHP Version
            $php_ok = version_compare(PHP_VERSION, '7.4', '>=');
            if (!$php_ok) {
                $issues[] = "PHP version must be 7.4 or higher";
            }
            
            // MySQL Extension
            $mysql_ok = extension_loaded('mysqli');
            if (!$mysql_ok) {
                $issues[] = "MySQLi extension not loaded";
            }
            
            // Database Connection
            $db_ok = false;
            $db_message = "Not Tested";
            try {
                $test_conn = @new mysqli('localhost', 'root', '', '', 3306);
                if ($test_conn->connect_error) {
                    $warnings[] = "Could not connect to MySQL with default credentials";
                    $db_message = "Connection Failed";
                } else {
                    $db_ok = true;
                    $db_message = "Connected";
                    $test_conn->close();
                }
            } catch (Exception $e) {
                $warnings[] = "Database connection test failed";
                $db_message = "Connection Failed";
            }
            
            // Check config file
            $config_ok = file_exists('config.php');
            
            // Check logs directory
            $logs_ok = is_writable('logs');
            if (!$logs_ok && file_exists('logs')) {
                $warnings[] = "logs directory is not writable";
            }
            
            // Overall status
            $status_ok = $php_ok && $mysql_ok && $db_ok && $config_ok;
            $status_text = $status_ok ? "System Ready" : "System Configuration Required";
            $status_class = $status_ok ? "status-ok" : "status-error";
        ?>
        
        <div class="overall-status">
            <h2><?php echo $status_text; ?></h2>
            <p>
                <?php if ($status_ok): ?>
                    All system requirements are met. You can proceed to use the application.
                <?php else: ?>
                    Please address the issues below before using the application.
                <?php endif; ?>
            </p>
            <div class="action-buttons">
                <?php if ($status_ok): ?>
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i> Go to Dashboard
                    </a>
                <?php endif; ?>
                <a href="?" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </a>
            </div>
        </div>

        <!-- Environment Check -->
        <div class="status-section">
            <h2>
                <i class="fas fa-server"></i> Server Environment
            </h2>
            
            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-<?php echo $php_ok ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    </span>
                    PHP Version
                </div>
                <div class="status-value">
                    <?php echo PHP_VERSION; ?>
                    <span class="<?php echo $php_ok ? 'status-ok' : 'status-error'; ?>">
                        <i class="fas fa-<?php echo $php_ok ? 'check' : 'times'; ?>"></i>
                        <?php echo $php_ok ? 'OK (7.4+)' : 'Outdated'; ?>
                    </span>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-<?php echo php_sapi_name() == 'cli' ? 'terminal' : 'globe'; ?>"></i>
                    </span>
                    SAPI Type
                </div>
                <div class="status-value">
                    <?php echo php_sapi_name(); ?>
                    <span class="status-ok">
                        <i class="fas fa-check"></i> Detected
                    </span>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-database"></i>
                    </span>
                    MySQLi Extension
                </div>
                <div class="status-value">
                    <?php echo $mysql_ok ? 'Loaded' : 'Not Loaded'; ?>
                    <span class="<?php echo $mysql_ok ? 'status-ok' : 'status-error'; ?>">
                        <i class="fas fa-<?php echo $mysql_ok ? 'check' : 'times'; ?>"></i>
                        <?php echo $mysql_ok ? 'Enabled' : 'Disabled'; ?>
                    </span>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-folder"></i>
                    </span>
                    Document Root
                </div>
                <div class="status-value">
                    <?php echo $_SERVER['DOCUMENT_ROOT']; ?>
                </div>
            </div>
        </div>

        <!-- Database Check -->
        <div class="status-section">
            <h2>
                <i class="fas fa-database"></i> Database Status
            </h2>
            
            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-<?php echo $db_ok ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    </span>
                    MySQL Connection
                </div>
                <div class="status-value">
                    <span class="<?php echo $db_ok ? 'status-ok' : 'status-error'; ?>">
                        <i class="fas fa-<?php echo $db_ok ? 'check' : 'times'; ?>"></i>
                        <?php echo $db_message; ?>
                    </span>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-gear"></i>
                    </span>
                    Config File
                </div>
                <div class="status-value">
                    <span class="<?php echo $config_ok ? 'status-ok' : 'status-error'; ?>">
                        <i class="fas fa-<?php echo $config_ok ? 'check' : 'times'; ?>"></i>
                        <?php echo $config_ok ? 'Found' : 'Missing'; ?>
                    </span>
                </div>
            </div>

            <div class="status-item">
                <div class="status-label">
                    <span class="status-icon">
                        <i class="fas fa-<?php echo $logs_ok ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    </span>
                    Logs Directory
                </div>
                <div class="status-value">
                    <span class="<?php echo $logs_ok ? 'status-ok' : 'status-warning'; ?>">
                        <i class="fas fa-<?php echo $logs_ok ? 'check' : 'warning'; ?>"></i>
                        <?php echo $logs_ok ? 'Writable' : 'Not Writable'; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Issues & Recommendations -->
        <?php if (!empty($issues) || !empty($warnings)): ?>
        <div class="status-section">
            <h2>
                <i class="fas fa-exclamation-triangle"></i> Issues & Recommendations
            </h2>
            
            <?php if (!empty($issues)): ?>
            <div style="margin-bottom: 20px;">
                <h3 style="color: #721c24; margin-bottom: 10px; font-size: 14px;">
                    <i class="fas fa-times-circle" style="color: #721c24;"></i> Critical Issues
                </h3>
                <ul style="margin-left: 20px; color: #721c24;">
                    <?php foreach ($issues as $issue): ?>
                    <li style="margin-bottom: 8px;"><?php echo $issue; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($warnings)): ?>
            <div>
                <h3 style="color: #856404; margin-bottom: 10px; font-size: 14px;">
                    <i class="fas fa-exclamation-circle" style="color: #856404;"></i> Warnings
                </h3>
                <ul style="margin-left: 20px; color: #856404;">
                    <?php foreach ($warnings as $warning): ?>
                    <li style="margin-bottom: 8px;"><?php echo $warning; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- System Information -->
        <div class="status-section">
            <h2>
                <i class="fas fa-info-circle"></i> System Information
            </h2>
            
            <div class="status-item">
                <div class="status-label">Server Software</div>
                <div class="status-value"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></div>
            </div>

            <div class="status-item">
                <div class="status-label">Current Time</div>
                <div class="status-value"><?php echo date('Y-m-d H:i:s'); ?></div>
            </div>

            <div class="status-item">
                <div class="status-label">Memory Limit</div>
                <div class="status-value"><?php echo ini_get('memory_limit'); ?></div>
            </div>

            <div class="status-item">
                <div class="status-label">Upload Max Size</div>
                <div class="status-value"><?php echo ini_get('upload_max_filesize'); ?></div>
            </div>

            <div class="status-item">
                <div class="status-label">POST Max Size</div>
                <div class="status-value"><?php echo ini_get('post_max_size'); ?></div>
            </div>

            <div class="status-item">
                <div class="status-label">Default Charset</div>
                <div class="status-value"><?php echo ini_get('default_charset'); ?></div>
            </div>
        </div>

        <!-- Quick Setup Guide -->
        <div class="status-section">
            <h2>
                <i class="fas fa-book"></i> Quick Setup Guide
            </h2>
            
            <h3 style="color: #2c3e50; margin: 15px 0 10px 0; font-size: 14px;">1. Update Configuration</h3>
            <p style="color: #7f8c8d; margin-bottom: 10px;">Edit <code>config.php</code> with your database credentials:</p>
            <div class="code-block">
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'logbook_db');
            </div>

            <h3 style="color: #2c3e50; margin: 15px 0 10px 0; font-size: 14px;">2. Initialize Database</h3>
            <p style="color: #7f8c8d; margin-bottom: 10px;">Run the SQL script in your MySQL client:</p>
            <div class="code-block">
mysql -u root -p < init_database.sql
            </div>

            <h3 style="color: #2c3e50; margin: 15px 0 10px 0; font-size: 14px;">3. Set File Permissions</h3>
            <p style="color: #7f8c8d; margin-bottom: 10px;">Ensure directories are writable (Linux/Mac):</p>
            <div class="code-block">
chmod 755 logs/
chmod 644 *.php
            </div>

            <h3 style="color: #2c3e50; margin: 15px 0 10px 0; font-size: 14px;">4. Access Application</h3>
            <p style="color: #7f8c8d;">Navigate to your application URL in the browser and refresh this page.</p>
        </div>

        <div class="footer">
            <p>Document Logbook System v1.0 | Diagnostic Page</p>
            <p style="margin-top: 10px; opacity: 0.8;">For support, refer to the README.md and INSTALL.md files.</p>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>
