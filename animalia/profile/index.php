<?php
/**
 * HerdLink - Public Profile
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Get user ID from URL path or query
$profileUserId = 0;

// Check for path like /profile/123 or /profile/index.php?id=123
if (isset($_GET['id'])) {
    $profileUserId = (int) $_GET['id'];
} else {
    // Try to parse from REQUEST_URI
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('/\/profile\/(\d+)/', $uri, $matches)) {
        $profileUserId = (int) $matches[1];
    }
}

// If no ID provided and user is logged in, show their profile
if (!$profileUserId && isLoggedIn()) {
    $profileUserId = getCurrentUserId();
}

if (!$profileUserId) {
    header('Location: ' . SITE_URL . '/auth/login.php');
    exit;
}

// Get profile user
$profileUser = fetchOne("SELECT * FROM users WHERE id = ?", [$profileUserId]);

if (!$profileUser) {
    $pageTitle = 'User Not Found - ' . SITE_NAME;
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <div style="max-width: 600px; margin: 4rem auto; text-align: center; padding: 2rem;">
        <h1>User Not Found</h1>
        <p>The profile you're looking for doesn't exist.</p>
        <a href="<?= url('') ?>" class="btn btn-primary" style="margin-top: 1rem;">Go Home</a>
    </div>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = e($profileUser['full_name'] ?? 'Profile') . ' - ' . SITE_NAME;

// Check if viewing own profile
$isOwnProfile = isLoggedIn() && getCurrentUserId() === $profileUserId;
$currentUserId = isLoggedIn() ? getCurrentUserId() : 0;

// Get stats
$animalsCount = getUserAnimalsCount($profileUserId);
$farmsCount = getUserFarmsCount($profileUserId);

// Get posts count
$postsCount = fetchValue("SELECT COUNT(*) FROM community_posts WHERE author_id = ?", [$profileUserId]);

// Get followers/following counts
$followersCount = fetchValue("SELECT COUNT(*) FROM follows WHERE following_id = ?", [$profileUserId]);
$followingCount = fetchValue("SELECT COUNT(*) FROM follows WHERE follower_id = ?", [$profileUserId]);

// Check if current user follows this profile
$isFollowing = false;
if ($currentUserId && !$isOwnProfile) {
    $isFollowing = fetchValue("SELECT COUNT(*) FROM follows WHERE follower_id = ? AND following_id = ?", [$currentUserId, $profileUserId]) > 0;
}

// Handle follow/unfollow
if (isPost() && isLoggedIn() && !$isOwnProfile) {
    $action = post('action', '');
    
    if ($action === 'follow') {
        insert('follows', [
            'follower_id' => $currentUserId,
            'following_id' => $profileUserId,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $isFollowing = true;
        $followersCount++;
    } elseif ($action === 'unfollow') {
        query("DELETE FROM follows WHERE follower_id = ? AND following_id = ?", [$currentUserId, $profileUserId]);
        $isFollowing = false;
        $followersCount--;
    }
}

// Get recent posts
$recentPosts = fetchAll(
    "SELECT cp.*, 
            (SELECT COUNT(*) FROM post_likes WHERE post_id = cp.id) as likes_count
     FROM community_posts cp
         WHERE cp.author_id = ?
             AND (cp.visibility IS NULL OR cp.visibility = 'public' OR ? = cp.author_id)
     ORDER BY cp.created_at DESC
     LIMIT 5",
    [$profileUserId]
);

// Get public animals (for sale or showcased)
$publicAnimals = fetchAll(
    "SELECT a.*, s.name as species_name, s.icon as species_icon, b.name as breed_name
     FROM animals a
     LEFT JOIN species s ON a.species_id = s.id
     LEFT JOIN breeds b ON a.breed_id = b.id
     WHERE a.owner_id = ? AND a.is_for_sale = 1
     ORDER BY a.created_at DESC
     LIMIT 6",
    [$profileUserId]
);

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }
    .profile-header {
        display: flex;
        gap: 2rem;
        align-items: flex-start;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--color-border);
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--color-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 600;
        flex-shrink: 0;
    }
    .profile-info {
        flex: 1;
    }
    .profile-name {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0 0 0.25rem;
    }
    .profile-role {
        color: var(--color-text-muted);
        margin-bottom: 0.75rem;
    }
    .profile-bio {
        margin-bottom: 1rem;
        line-height: 1.6;
    }
    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        color: var(--color-text-muted);
        font-size: 0.875rem;
    }
    .profile-meta-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .profile-stats {
        display: flex;
        gap: 2rem;
        margin: 1.5rem 0;
    }
    .profile-stat {
        text-align: center;
    }
    .profile-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
    }
    .profile-stat-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }
    .profile-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1rem;
    }
    @media (max-width: 600px) {
        .profile-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .profile-stats {
            justify-content: center;
        }
        .profile-meta {
            justify-content: center;
        }
        .profile-actions {
            justify-content: center;
        }
    }
</style>

<div class="profile-container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <?php if (!empty($profileUser['avatar_url'])): ?>
                <img src="<?= e($profileUser['avatar_url']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;">
            <?php else: ?>
                <?= strtoupper(substr($profileUser['full_name'] ?? 'U', 0, 1)) ?>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1 class="profile-name"><?= e($profileUser['full_name'] ?? 'Unknown User') ?></h1>
            <div class="profile-role">
                <span class="badge badge-primary"><?= e(ucfirst($profileUser['role'] ?? 'Owner')) ?></span>
            </div>
            
            <?php if (!empty($profileUser['bio'])): ?>
                <p class="profile-bio"><?= nl2br(e($profileUser['bio'])) ?></p>
            <?php endif; ?>
            
            <div class="profile-meta">
                <?php if (!empty($profileUser['location'])): ?>
                    <span class="profile-meta-item">
                        &#x1F4CD; <?= e($profileUser['location']) ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($profileUser['website'])): ?>
                    <a href="<?= e($profileUser['website']) ?>" target="_blank" class="profile-meta-item" style="color: var(--color-primary);">
                        &#x1F517; Website
                    </a>
                <?php endif; ?>
                <span class="profile-meta-item">
                    &#x1F4C5; Joined <?= formatDate($profileUser['created_at']) ?>
                </span>
            </div>
            
            <div class="profile-stats">
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $animalsCount ?></div>
                    <div class="profile-stat-label">Animals</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $farmsCount ?></div>
                    <div class="profile-stat-label">Farms</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $postsCount ?></div>
                    <div class="profile-stat-label">Posts</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $followersCount ?></div>
                    <div class="profile-stat-label">Followers</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?= $followingCount ?></div>
                    <div class="profile-stat-label">Following</div>
                </div>
            </div>
            
            <div class="profile-actions">
                <?php if ($isOwnProfile): ?>
                    <a href="<?= url('dashboard/profile') ?>" class="btn btn-primary">Edit Profile</a>
                    <a href="<?= url('dashboard/community/post.php') ?>" class="btn btn-outline">Create Post</a>
                <?php elseif (isLoggedIn()): ?>
                    <form method="POST" style="margin: 0;">
                        <?php if ($isFollowing): ?>
                            <input type="hidden" name="action" value="unfollow">
                            <button type="submit" class="btn btn-outline">Unfollow</button>
                        <?php else: ?>
                            <input type="hidden" name="action" value="follow">
                            <button type="submit" class="btn btn-primary">Follow</button>
                        <?php endif; ?>
                    </form>
                <?php else: ?>
                    <a href="<?= url('auth/login.php') ?>" class="btn btn-primary">Login to Follow</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Recent Posts -->
    <div class="mb-4">
        <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Recent Posts</h2>
        
        <?php if (!empty($recentPosts)): ?>
            <?php foreach ($recentPosts as $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <p style="margin-bottom: 0.75rem; line-height: 1.6;"><?= nl2br(e(truncate($post['content'], 300))) ?></p>
                        <div class="flex gap-4 text-sm text-muted">
                            <span><?= timeAgo($post['created_at']) ?></span>
                            <span>&#x2764; <?= $post['likes_count'] ?> likes</span>
                            <span>&#x1F4AC; <?= $post['comments_count'] ?> comments</span>
                            <?php if (isLoggedIn()): ?>
                                <a href="<?= url('dashboard/community/view.php?id=' . $post['id']) ?>">View Post</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center text-muted" style="padding: 2rem;">
                    No posts yet.
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Animals For Sale -->
    <?php if (!empty($publicAnimals)): ?>
        <div class="mb-4">
            <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Animals For Sale</h2>
            <div class="grid grid-3">
                <?php foreach ($publicAnimals as $animal): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="flex gap-2 mb-2">
                                <span><?= e($animal['species_icon'] ?? '&#x1F43E;') ?></span>
                                <strong><?= e($animal['name']) ?></strong>
                            </div>
                            <div class="text-sm text-muted mb-2">
                                <?= e($animal['species_name'] ?? 'Unknown') ?>
                                <?php if ($animal['breed_name']): ?>
                                    - <?= e($animal['breed_name']) ?>
                                <?php endif; ?>
                            </div>
                            <?php if ($animal['sale_price']): ?>
                                <div style="font-weight: 600; color: var(--color-primary);">
                                    <?= formatCurrency($animal['sale_price']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
