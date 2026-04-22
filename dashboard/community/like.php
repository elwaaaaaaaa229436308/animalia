<?php
/**
 * HerdLink - Like Post Handler
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

if (!isPost()) {
    redirect(url('dashboard/community'));
}

$postId = (int) post('post_id', 0);
$userId = getCurrentUserId();
$redirectUrl = post('redirect', url('dashboard/community'));

if (!$postId) {
    redirect($redirectUrl);
}

// Check if post exists
$post = fetchOne("SELECT id FROM community_posts WHERE id = ?", [$postId]);
if (!$post) {
    redirect($redirectUrl);
}

// Check if already liked
$existingLike = fetchOne(
    "SELECT id FROM post_likes WHERE post_id = ? AND user_id = ?",
    [$postId, $userId]
);

if ($existingLike) {
    // Unlike
    query("DELETE FROM post_likes WHERE post_id = ? AND user_id = ?", [$postId, $userId]);
    query("UPDATE community_posts SET likes_count = GREATEST(likes_count - 1, 0) WHERE id = ?", [$postId]);
} else {
    // Like
    insert('post_likes', [
        'post_id' => $postId,
        'user_id' => $userId,
        'created_at' => date('Y-m-d H:i:s')
    ]);
    query("UPDATE community_posts SET likes_count = likes_count + 1 WHERE id = ?", [$postId]);
}

redirect($redirectUrl);
