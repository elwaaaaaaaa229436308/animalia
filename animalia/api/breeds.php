<?php
/**
 * API: Get breeds by species
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$speciesId = $_GET['species_id'] ?? '';

if (!$speciesId) {
    echo json_encode([]);
    exit;
}

$breeds = getBreedsBySpecies($speciesId);
echo json_encode($breeds);
