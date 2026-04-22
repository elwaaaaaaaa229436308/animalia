<?php
/**
 * HerdLink - Group Invitations
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Group Invitations - ' . SITE_NAME;
$pageHeading = 'Group Invitations';
$currentPage = 'invitations';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();

// Handle accept/reject invitation
if (isPost() && post('action') === 'respond_invite') {
    $invitationId = (int) post('invitation_id', 0);
    $response = post('response'); // 'accept' or 'reject'
    
    if ($invitationId && in_array($response, ['accept', 'reject'])) {
        $invitation = fetchOne(
            "SELECT gi.*, u.email FROM group_invitations gi 
             JOIN users u ON u.email = gi.email 
             WHERE gi.id = ? AND u.id = ?", 
            [$invitationId, $userId]
        );
        
        if ($invitation) {
            if ($response === 'accept') {
                // Add to group
                insert('group_members', [
                    'group_id' => $invitation['group_id'],
                    'user_id' => $userId,
                    'role' => 'member',
                    'joined_at' => date('Y-m-d H:i:s')
                ]);
                query("UPDATE community_groups SET members_count = members_count + 1 WHERE id = ?", 
                      [$invitation['group_id']]);
                query("UPDATE group_invitations SET status = 'accepted', user_id = ? WHERE id = ?", 
                      [$userId, $invitationId]);
                flash('success', 'You joined the group!');
            } else {
                query("UPDATE group_invitations SET status = 'rejected' WHERE id = ?", [$invitationId]);
                flash('success', 'Invitation rejected.');
            }
            redirect(url('dashboard/groups/invitations.php'));
        }
    }
}

// Get pending invitations for current user's email
$currentUser = getCurrentUser();
$invitations = fetchAll(
    "SELECT gi.*, cg.name as group_name, cg.id as group_id, cg.description, 
            COUNT(gm.id) as member_count
     FROM group_invitations gi
     JOIN community_groups cg ON gi.group_id = cg.id
     LEFT JOIN group_members gm ON cg.id = gm.group_id
     WHERE gi.email = ? AND gi.status = 'pending' AND gi.expires_at > NOW()
     GROUP BY gi.id
     ORDER BY gi.created_at DESC",
    [$currentUser['email']]
);

// Get past invitations (accepted/rejected/expired)
$pastInvitations = fetchAll(
    "SELECT gi.*, cg.name as group_name, cg.id as group_id
     FROM group_invitations gi
     JOIN community_groups cg ON gi.group_id = cg.id
     WHERE gi.email = ? AND (gi.status != 'pending' OR gi.expires_at <= NOW())
     ORDER BY gi.created_at DESC
     LIMIT 10",
    [$currentUser['email']]
);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Group Invitations</h1>
        <p class="page-description">Manage your group invitations</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/groups') ?>" class="btn btn-outline">Back to Groups</a>
    </div>
</div>

<?php if (!empty($invitations)): ?>
    <!-- Pending Invitations -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Pending Invitations (<?= count($invitations) ?>)</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php foreach ($invitations as $invite): ?>
                <div style="padding: 1.5rem; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="margin: 0 0 0.5rem;">
                            <a href="<?= url('dashboard/groups/view.php?id=' . $invite['group_id']) ?>" style="text-decoration: none; color: inherit;">
                                <?= e($invite['group_name']) ?>
                            </a>
                        </h4>
                        <p class="text-sm text-muted" style="margin: 0 0 0.5rem;">
                            <?= truncate($invite['description'] ?? 'No description', 100) ?>
                        </p>
                        <small class="text-muted">
                            👥 <?= $invite['member_count'] ?> members • 
                            Expires <?= formatDate($invite['expires_at']) ?>
                        </small>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="respond_invite">
                            <input type="hidden" name="invitation_id" value="<?= $invite['id'] ?>">
                            <input type="hidden" name="response" value="accept">
                            <button type="submit" class="btn btn-primary">Accept</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="respond_invite">
                            <input type="hidden" name="invitation_id" value="<?= $invite['id'] ?>">
                            <input type="hidden" name="response" value="reject">
                            <button type="submit" class="btn btn-outline">Reject</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="card mb-4">
        <div class="card-body">
            <div style="text-align: center; padding: 2rem;">
                <h3>No Pending Invitations</h3>
                <p class="text-muted">Join groups and wait for invitations from group admins!</p>
                <a href="<?= url('dashboard/groups') ?>" class="btn btn-primary">Browse Groups</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($pastInvitations)): ?>
    <!-- Past Invitations -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Past Invitations</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--color-border);">
                        <th style="text-align: left; padding: 1rem; font-weight: 600;">Group</th>
                        <th style="text-align: left; padding: 1rem; font-weight: 600;">Status</th>
                        <th style="text-align: left; padding: 1rem; font-weight: 600;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pastInvitations as $past): ?>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem;"><?= e($past['group_name']) ?></td>
                            <td style="padding: 1rem;">
                                <span class="badge badge-secondary">
                                    <?php 
                                    $status = $past['status'];
                                    if ($status === 'pending' && strtotime($past['expires_at']) < time()) {
                                        echo 'Expired';
                                    } else {
                                        echo ucfirst($status);
                                    }
                                    ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;"><?= formatDate($past['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
