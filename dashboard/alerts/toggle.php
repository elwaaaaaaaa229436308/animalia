<?php
/**
 * HerdLink - Toggle Alert Status
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

if (!isPost()) {
    redirect(url('dashboard/alerts'));
}

$userId = getCurrentUserId();
$alertId = (int) post('id', 0);
$completed = (int) post('completed', 0);

if (!$alertId) {
    redirect(url('dashboard/alerts'));
}

// Verify ownership
$alert = fetchOne(
    "SELECT id FROM smart_alerts WHERE id = ? AND user_id = ?",
    [$alertId, $userId]
);

if (!$alert) {
    flash('error', 'Alert not found or access denied.');
    redirect(url('dashboard/alerts'));
}

try {
    query(
        "UPDATE smart_alerts SET is_completed = ? WHERE id = ? AND user_id = ?",
        [$completed, $alertId, $userId]
    );
    
    flash('success', $completed ? 'Alert marked as completed!' : 'Alert marked as active!');
} catch (Exception $e) {
    flash('error', 'Failed to update alert: ' . $e->getMessage());
}

redirect(url('dashboard/alerts'));
