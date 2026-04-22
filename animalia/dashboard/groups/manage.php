<?php
/**
 * HerdLink - Group Management
 */

require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Manage Group - ' . SITE_NAME;
$currentPage = 'groups';

require_once __DIR__ . '/../../includes/dashboard_header.php';

$userId = getCurrentUserId();
$groupId = (int) get('id', 0);

if (!$groupId) {
    redirect(url('dashboard/groups'));
}

// Get group
$group = getGroupById($groupId);
if (!$group) {
    flash('error', 'Group not found.');
    redirect(url('dashboard/groups'));
}

// Check if user is owner/admin of group
$userRole = getUserGroupRole($groupId, $userId);
if (!in_array($userRole, ['owner', 'admin'])) {
    flash('error', 'Only group admins can manage this group.');
    redirect(url('dashboard/groups/view.php?id=' . $groupId));
}

$pageHeading = 'Manage: ' . $group['name'];

// Handle member role update
if (isPost() && post('action') === 'update_role') {
    $memberId = (int) post('member_id', 0);
    $newRole = post('role', '');
    
    if ($memberId && in_array($newRole, ['admin', 'moderator', 'member'])) {
        // Only owner can change admin role
        if ($newRole === 'admin' && $userRole !== 'owner') {
            flash('error', 'Only group owner can assign admin role.');
        } else {
            query("UPDATE group_members SET role = ? WHERE id = ? AND group_id = ?", 
                  [$newRole, $memberId, $groupId]);
            flash('success', 'Member role updated!');
            redirect(url('dashboard/groups/manage.php?id=' . $groupId));
        }
    }
}

// Handle member removal
if (isPost() && post('action') === 'remove_member') {
    $memberId = (int) post('member_id', 0);
    
    if ($memberId) {
        query("DELETE FROM group_members WHERE id = ? AND group_id = ?", 
              [$memberId, $groupId]);
        query("UPDATE community_groups SET members_count = members_count - 1 WHERE id = ?", [$groupId]);
        flash('success', 'Member removed!');
        redirect(url('dashboard/groups/manage.php?id=' . $groupId));
    }
}

// Handle invitation send
if (isPost() && post('action') === 'send_invite') {
    $inviteEmail = trim(post('invite_email', ''));
    
    if (empty($inviteEmail)) {
        flash('error', 'Please enter an email address.');
    } else {
        // Check if already member
        $existingMember = fetchOne(
            "SELECT gm.id FROM group_members gm 
             JOIN users u ON gm.user_id = u.id 
             WHERE gm.group_id = ? AND u.email = ?", 
            [$groupId, $inviteEmail]
        );
        
        if ($existingMember) {
            flash('error', 'This user is already a member.');
        } else {
            // Check for existing pending invitation
            $existingInvite = fetchOne(
                "SELECT id FROM group_invitations 
                 WHERE group_id = ? AND email = ? AND status = 'pending'", 
                [$groupId, $inviteEmail]
            );
            
            if ($existingInvite) {
                flash('error', 'Invitation already sent to this email.');
            } else {
                insert('group_invitations', [
                    'group_id' => $groupId,
                    'invited_by' => $userId,
                    'email' => $inviteEmail,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s'),
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days'))
                ]);
                
                flash('success', 'Invitation sent to ' . $inviteEmail);
                redirect(url('dashboard/groups/manage.php?id=' . $groupId));
            }
        }
    }
}

// Get group members
$members = fetchAll(
    "SELECT gm.*, u.full_name, u.email, u.avatar_url FROM group_members gm 
     JOIN users u ON gm.user_id = u.id 
     WHERE gm.group_id = ? 
     ORDER BY gm.role DESC, gm.joined_at DESC",
    [$groupId]
);

// Get pending invitations
$invitations = fetchAll(
    "SELECT gi.*, u.full_name FROM group_invitations gi 
     LEFT JOIN users u ON gi.user_id = u.id 
     WHERE gi.group_id = ? AND gi.status = 'pending' 
     ORDER BY gi.created_at DESC",
    [$groupId]
);
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($group['name']) ?></h1>
        <p class="page-description">Manage members and invitations</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('dashboard/groups/view.php?id=' . $groupId) ?>" class="btn btn-outline">Back to Group</a>
    </div>
</div>

<!-- Send Invitation -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Invite Members</h3>
    </div>
    <div class="card-body">
        <form method="POST">
            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <input 
                        type="email" 
                        name="invite_email" 
                        class="form-input" 
                        placeholder="Enter email address..."
                        required
                    >
                </div>
                <input type="hidden" name="action" value="send_invite">
                <button type="submit" class="btn btn-primary">Send Invite</button>
            </div>
        </form>
    </div>
</div>

<!-- Pending Invitations -->
<?php if (!empty($invitations)): ?>
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Pending Invitations (<?= count($invitations) ?>)</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--color-border);">
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Email</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Invited By</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Expires</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invitations as $inv): ?>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 1rem;"><?= e($inv['email']) ?></td>
                        <td style="padding: 1rem;">
                            <?php 
                            $inviter = getCurrentUserId() === (int)$inv['invited_by'] ? 'You' : $inv['email'];
                            echo $inviter;
                            ?>
                        </td>
                        <td style="padding: 1rem;"><?= formatDate($inv['expires_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Group Members -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Members (<?= count($members) ?>)</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--color-border);">
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Member</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Email</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Role</th>
                    <th style="text-align: left; padding: 1rem; font-weight: 600;">Joined</th>
                    <th style="text-align: center; padding: 1rem; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $member): ?>
                    <tr style="border-bottom: 1px solid var(--color-border);">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--color-gray-200); display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                    <?php if ($member['avatar_url']): ?>
                                        <img src="<?= e($member['avatar_url']) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" alt="Avatar">
                                    <?php else: ?>
                                        <?= strtoupper(substr($member['full_name'], 0, 1)) ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong><?= e($member['full_name']) ?></strong>
                                    <?php if ($member['user_id'] == $userId): ?>
                                        <span class="badge badge-info" style="margin-left: 0.5rem;">You</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem;"><?= e($member['email']) ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <span class="badge badge-secondary"><?= ucfirst($member['role']) ?></span>
                        </td>
                        <td style="padding: 1rem;"><?= formatDate($member['joined_at']) ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <?php if ($member['user_id'] != $userId && in_array($member['role'], ['member', 'moderator'])): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="update_role">
                                    <input type="hidden" name="member_id" value="<?= $member['id'] ?>">
                                    <select name="role" class="form-select" style="display: inline-block; width: auto;" onchange="this.form.submit();">
                                        <option value="">Change Role...</option>
                                        <option value="admin">Make Admin</option>
                                        <option value="moderator" selected>Moderator</option>
                                        <option value="member">Member</option>
                                    </select>
                                </form>
                                <form method="POST" style="display: inline; margin-left: 0.5rem;" onsubmit="return confirm('Remove this member?');">
                                    <input type="hidden" name="action" value="remove_member">
                                    <input type="hidden" name="member_id" value="<?= $member['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/dashboard_footer.php'; ?>
