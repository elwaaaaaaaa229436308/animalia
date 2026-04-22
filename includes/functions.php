<?php
/**
 * Helper Functions
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    // If headers not sent, use header redirect. Otherwise fall back to JS/meta refresh
    if (!headers_sent()) {
        header("Location: {$url}");
        exit;
    }

    $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    echo "<script>window.location.href='{$safe}';</script>";
    echo "<noscript><meta http-equiv=\"refresh\" content=\"0;url={$safe}\" /></noscript>";
    exit;
}

/**
 * Get site URL with path
 */
function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path) {
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Flash message
 */
function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}

/**
 * Check for flash message
 */
function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}

/**
 * Format date
 */
function formatDate($date, $format = 'M j, Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime, $format = 'M j, Y g:i A') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

/**
 * Time ago
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
    
    return formatDate($datetime);
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'USD') {
    return '$' . number_format($amount, 2);
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

/**
 * Generate slug
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'n-a';
}

/**
 * Get pagination
 */
function paginate($total, $page = 1, $perPage = null) {
    $perPage = $perPage ?? ITEMS_PER_PAGE;
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $page,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_prev' => $page > 1,
        'has_next' => $page < $totalPages
    ];
}

/**
 * Upload file
 */
function uploadFile($file, $directory = '') {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload failed'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Check file type and size limits
    if (in_array($ext, IMAGE_EXTENSIONS)) {
        if ($file['size'] > MAX_IMAGE_SIZE) {
            return ['success' => false, 'error' => 'Image too large (max 5MB)'];
        }
    } elseif (in_array($ext, VIDEO_EXTENSIONS)) {
        if ($file['size'] > MAX_VIDEO_SIZE) {
            return ['success' => false, 'error' => 'Video too large (max 100MB)'];
        }
    } else {
        return ['success' => false, 'error' => 'File type not allowed'];
    }
    
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    $uploadDir = UPLOAD_DIR . $directory;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = $uploadDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true,
            'filename' => $filename,
            'path' => $directory . '/' . $filename,
            'url' => url('uploads/' . $directory . '/' . $filename),
            'type' => in_array($ext, VIDEO_EXTENSIONS) ? 'video' : 'image'
        ];
    }
    
    return ['success' => false, 'error' => 'Failed to save file'];
}

/**
 * Delete file
 */
function deleteFile($path) {
    $filepath = UPLOAD_DIR . $path;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Get species list
 */
function getSpecies() {
    return fetchAll("SELECT * FROM species ORDER BY name");
}

/**
 * Get breeds by species
 */
function getBreedsBySpecies($speciesId) {
    return fetchAll("SELECT * FROM breeds WHERE species_id = ? ORDER BY name", [$speciesId]);
}

/**
 * Get user's animals count
 */
function getUserAnimalsCount($userId) {
    return fetchValue("SELECT COUNT(*) FROM animals WHERE owner_id = ?", [$userId]);
}

/**
 * Get user's farms count
 */
function getUserFarmsCount($userId) {
    return fetchValue("SELECT COUNT(*) FROM farms WHERE owner_id = ?", [$userId]);
}

/**
 * Get user's active alerts count
 */
function getUserActiveAlertsCount($userId) {
    return fetchValue("SELECT COUNT(*) FROM smart_alerts WHERE user_id = ? AND is_completed = FALSE", [$userId]);
}

/**
 * Get user's active listings count
 */
function getUserActiveListingsCount($userId) {
    return fetchValue("SELECT COUNT(*) FROM marketplace_listings WHERE seller_id = ? AND status = 'active'", [$userId]);
}

/**
 * Get user's animals
 */
function getUserAnimals($userId, $limit = null, $offset = 0) {
    $sql = "SELECT a.*, s.name as species_name, s.icon as species_icon, 
                   b.name as breed_name, f.name as farm_name,
                   (SELECT url FROM animal_photos WHERE animal_id = a.id AND is_primary = 1 LIMIT 1) as primary_photo
            FROM animals a
            LEFT JOIN species s ON a.species_id = s.id
            LEFT JOIN breeds b ON a.breed_id = b.id
            LEFT JOIN farms f ON a.farm_id = f.id
            WHERE a.owner_id = ?
            ORDER BY a.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT {$limit} OFFSET {$offset}";
    }
    
    return fetchAll($sql, [$userId]);
}

/**
 * Get user's farms
 */
function getUserFarms($userId) {
    return fetchAll("SELECT * FROM farms WHERE owner_id = ? ORDER BY name", [$userId]);
}

/**
 * Get upcoming alerts
 */
function getUpcomingAlerts($userId, $limit = 5) {
    return fetchAll(
        "SELECT sa.*, a.name as animal_name 
         FROM smart_alerts sa
         LEFT JOIN animals a ON sa.animal_id = a.id
         WHERE sa.user_id = ? AND sa.is_completed = FALSE
         ORDER BY sa.due_date ASC
         LIMIT ?",
        [$userId, $limit]
    );
}

/**
 * Validate request method
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function isGet() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Get POST data
 */
function post($key, $default = null) {
    return $_POST[$key] ?? $default;
}

/**
 * Get GET data
 */
function get($key, $default = null) {
    return $_GET[$key] ?? $default;
}

/**
 * JSON response
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get priority badge class
 */
function getPriorityClass($priority) {
    switch ($priority) {
        case 'urgent': return 'badge-danger';
        case 'high': return 'badge-warning';
        case 'medium': return 'badge-info';
        default: return 'badge-secondary';
    }
}

/**
 * Get status badge class
 */
function getStatusClass($status) {
    switch ($status) {
        case 'active': return 'badge-success';
        case 'sold': return 'badge-info';
        case 'deceased': return 'badge-dark';
        case 'lost': return 'badge-danger';
        default: return 'badge-secondary';
    }
}

/**
 * Get user by ID
 */
function getUserById($userId) {
    return fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
}

/**
 * Get profile URL for a user
 */
function profileUrl($userId) {
    return url('profile/index.php?id=' . $userId);
}

/**
 * Get all community groups
 */
function getAllGroups($limit = null, $offset = 0) {
    $sql = "SELECT cg.*, u.full_name as owner_name,
            (SELECT COUNT(*) FROM group_members WHERE group_id = cg.id) as member_count
            FROM community_groups cg
            LEFT JOIN users u ON cg.owner_id = u.id
            ORDER BY cg.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT $limit OFFSET $offset";
    }
    
    return fetchAll($sql);
}

/**
 * Get group by ID
 */
function getGroupById($groupId) {
    return fetchOne(
        "SELECT cg.*, u.full_name as owner_name,
         (SELECT COUNT(*) FROM group_members WHERE group_id = cg.id) as member_count
         FROM community_groups cg
         LEFT JOIN users u ON cg.owner_id = u.id
         WHERE cg.id = ?",
        [$groupId]
    );
}

/**
 * Get user's groups
 */
function getUserGroups($userId) {
    return fetchAll(
        "SELECT cg.*, u.full_name as owner_name,
         (SELECT COUNT(*) FROM group_members WHERE group_id = cg.id) as member_count,
         (SELECT role FROM group_members WHERE group_id = cg.id AND user_id = ?) as user_role
         FROM community_groups cg
         LEFT JOIN users u ON cg.owner_id = u.id
         JOIN group_members gm ON cg.id = gm.group_id
         WHERE gm.user_id = ?
         ORDER BY cg.created_at DESC",
        [$userId, $userId]
    );
}

/**
 * Get group members
 */
function getGroupMembers($groupId) {
    return fetchAll(
        "SELECT u.*, gm.role, gm.joined_at
         FROM group_members gm
         JOIN users u ON gm.user_id = u.id
         WHERE gm.group_id = ?
         ORDER BY gm.role DESC, gm.joined_at ASC",
        [$groupId]
    );
}

/**
 * Check if user is group member
 */
function isGroupMember($groupId, $userId) {
    $result = fetchOne(
        "SELECT id FROM group_members WHERE group_id = ? AND user_id = ?",
        [$groupId, $userId]
    );
    return !empty($result);
}

/**
 * Get user's role in group
 */
function getUserGroupRole($groupId, $userId) {
    $result = fetchOne(
        "SELECT role FROM group_members WHERE group_id = ? AND user_id = ?",
        [$groupId, $userId]
    );
    return $result ? $result['role'] : null;
}

/**
 * Get group posts
 */
function getGroupPosts($groupId, $limit = 20, $offset = 0) {
    return fetchAll(
        "SELECT gp.*, u.full_name as author_name, u.avatar_url as author_avatar,
         (SELECT COUNT(*) FROM group_posts WHERE group_id = gp.group_id) as group_post_count
         FROM group_posts gp
         JOIN users u ON gp.author_id = u.id
         WHERE gp.group_id = ?
         ORDER BY gp.created_at DESC
         LIMIT ? OFFSET ?",
        [$groupId, $limit, $offset]
    );
}

