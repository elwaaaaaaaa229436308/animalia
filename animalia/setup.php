<?php
/**
 * Setup script to create database tables
 */

require_once __DIR__ . '/config/config.php';

try {
    // Create database connection
    $dsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    
    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            // Skip comments and USE statements
            if (strpos($statement, '--') === 0 || strpos($statement, 'USE ') === 0) {
                continue;
            }
            try {
                $pdo->exec($statement);
                echo "✓ Executed: " . substr($statement, 0, 50) . "...\n";
            } catch (Exception $e) {
                echo "✗ Error: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n✓ Database setup complete!\n";
    echo "Now add group invitation support...\n";
    
    // Add group invitations table
    $pdo->exec("USE " . DB_NAME);
    $invitationTable = "CREATE TABLE IF NOT EXISTS group_invitations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        group_id INT NOT NULL,
        invited_by INT NOT NULL,
        user_id INT,
        email VARCHAR(255),
        status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME,
        FOREIGN KEY (group_id) REFERENCES community_groups(id) ON DELETE CASCADE,
        FOREIGN KEY (invited_by) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_group (group_id),
        INDEX idx_email (email),
        INDEX idx_status (status)
    ) ENGINE=InnoDB";
    
    $pdo->exec($invitationTable);
    echo "✓ Group invitations table created\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
