<?php
/**
 * HerdLink - Delete Animal
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();

$userId = getCurrentUserId();
$animalId = get('id');

if (!$animalId) {
    flash('error', 'Animal not found.');
    redirect(url('dashboard/animals'));
}

// Verify ownership
$animal = fetchOne(
    "SELECT id, name FROM animals WHERE id = ? AND owner_id = ?",
    [$animalId, $userId]
);

if (!$animal) {
    flash('error', 'Animal not found or access denied.');
    redirect(url('dashboard/animals'));
}

try {
    // Delete related records (photos, health records, alerts) will be cascade deleted by foreign keys
    delete('animals', 'id = ? AND owner_id = ?', [$animalId, $userId]);
    
    flash('success', 'Animal "' . $animal['name'] . '" deleted successfully.');
} catch (Exception $e) {
    flash('error', 'Failed to delete animal: ' . $e->getMessage());
}

redirect(url('dashboard/animals'));
