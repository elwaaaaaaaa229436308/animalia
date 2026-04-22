<?php
require_once __DIR__ . '/config/config.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
$pdo = new PDO($dsn, DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    // Check if video_url column exists in post_comments
    $result = $pdo->query('SHOW COLUMNS FROM post_comments LIKE "video_url"');
    $exists = $result->rowCount() > 0;
    
    if (!$exists) {
        $pdo->exec('ALTER TABLE post_comments ADD COLUMN video_url VARCHAR(500) NULL');
        echo "✓ Added video_url column to post_comments\n";
    } else {
        echo "✓ video_url column already exists\n";
    }
    
    // Check if video_url column exists in community_posts
    $result = $pdo->query('SHOW COLUMNS FROM community_posts LIKE "video_url"');
    $exists = $result->rowCount() > 0;
    
    if (!$exists) {
        $pdo->exec('ALTER TABLE community_posts ADD COLUMN video_url VARCHAR(500) NULL');
        echo "✓ Added video_url column to community_posts\n";
    } else {
        echo "✓ video_url column already exists in community_posts\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
?>
