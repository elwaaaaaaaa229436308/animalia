<?php
require_once __DIR__ . '/config/config.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
$pdo = new PDO($dsn, DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    // Add columns to group_posts table
    $result = $pdo->query('SHOW COLUMNS FROM group_posts LIKE "image_url"');
    if ($result->rowCount() === 0) {
        $pdo->exec('ALTER TABLE group_posts ADD COLUMN image_url VARCHAR(500) NULL');
        echo "✓ Added image_url column to group_posts\n";
    } else {
        echo "✓ image_url column already exists in group_posts\n";
    }
    
    $result = $pdo->query('SHOW COLUMNS FROM group_posts LIKE "video_url"');
    if ($result->rowCount() === 0) {
        $pdo->exec('ALTER TABLE group_posts ADD COLUMN video_url VARCHAR(500) NULL');
        echo "✓ Added video_url column to group_posts\n";
    } else {
        echo "✓ video_url column already exists in group_posts\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
?>
