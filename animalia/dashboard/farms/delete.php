<?php
/**
 * HerdLink - Delete Farm
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

if (!isPost()) {
    redirect(url('dashboard/farms'));
}

$userId = getCurrentUserId();
$farmId = post('id');

if (!$farmId) {
    flash('error', 'Farm not found.');
    redirect(url('dashboard/farms'));
}

// Verify ownership
$farm = fetchOne(
    "SELECT id FROM farms WHERE id = ? AND owner_id = ?",
    [$farmId, $userId]
);

if (!$farm) {
    flash('error', 'Farm not found or access denied.');
    redirect(url('dashboard/farms'));
}

try {
    // Delete the farm (animals will have farm_id set to NULL due to ON DELETE SET NULL)
    delete('farms', 'id = ? AND owner_id = ?', [$farmId, $userId]);
    
    flash('success', 'Farm deleted successfully.');
} catch (Exception $e) {
    flash('error', 'Failed to delete farm: ' . $e->getMessage());
}

redirect(url('dashboard/farms'));
