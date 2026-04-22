# 🐂 Community Groups - Complete Feature Guide

## Overview
Any user can create groups and act as a group owner/admin with full control over members, roles, and invitations.

---

## 🎯 Features for Regular Users

### Create a Group
1. Go to **Groups** → **+ Create Group**
2. Fill in:
   - **Name** (unique, 3+ characters)
   - **Description** (what's the group about)
   - **Category** (breed, location, topic, professional, hobby, or other)
   - **Image** (optional)
   - **Privacy** (Public = anyone can join, Private = by invitation only)
3. Click **Create** → You become the group OWNER

### Discover Groups
1. Go to **Groups** in sidebar
2. **Filter**: 
   - "All Groups" - see all public groups
   - "My Groups" - see groups you've joined
3. **Search** by name or description
4. Click any group card to view details

### Join a Public Group
1. Browse groups
2. Click "Join Group" button
3. Instantly become a member
4. Start posting discussions!

### Post to Group
- Only group members can post
- Share experiences, ask questions, discuss topics
- Based on group theme

### Manage Invitations
1. Go to **Invitations** in sidebar (📬)
2. View all pending invitations (expire in 30 days)
3. **Accept** - join the group
4. **Reject** - decline the invitation
5. See history of past invitations

---

## 👑 Features for Group Owners/Admins

### Manage Your Group
1. Open group → **Manage Group** button (admins only)
2. You see two sections:

#### A) Invite Members
- Enter email address
- Click **Send Invite**
- Invitations expire in 30 days
- Invited user gets notification in "Invitations" section

#### B) Manage Members
- See all current members with:
  - Avatar
  - Full name
  - Email
  - Current role (Owner, Admin, Moderator, Member)
  - Join date
  
- **Promote to Admin**: 
  - Owner only can do this
  - Admins can then manage members too
  
- **Make Moderator**:
  - Can moderate content and members
  
- **Remove Member**:
  - Kicks them out of group
  - With confirmation dialog

#### C) Pending Invitations
- See all sent invitations
- Email addresses
- When they expire
- Status

### Role Hierarchy
```
Owner         → Full control, can assign admins, manages invitations
  ├── Admin   → Can invite, manage members (except removing admins)
  ├── Moderator → Can manage posts and members
  └── Member  → Can post and comment
```

---

## 🛡️ Admin Features (Platform Admins)

### User Management
**Go to**: Admin Dashboard → **Users**

- View all users
- Search by name/email
- Filter by role
- Change user roles (Owner, Breeder, Farm Manager, Vet, Admin)
- See role counts and join dates

### Group Moderation
**Go to**: Admin Dashboard → **Groups**

- View statistics:
  - Total groups
  - Public vs Private count
  - Total members and posts
  
- Search/filter groups
- See group details:
  - Member count
  - Post count
  - Category
  - Privacy status
  
- **Delete groups** (with confirmation)
- See who owns each group

---

## 🔒 Privacy & Security

### Public Groups
- Anyone can see in group list
- Anyone can join instantly
- Any member can post

### Private Groups
- **Hidden** from non-members
- Only members can see group details
- Only by invitation
- More secure for professional/sensitive topics

### Invitations
- Email-based
- 30-day expiration
- Can only accept if you use same email as your account
- Can accept, reject, or ignore

### Role Permissions
| Action | Owner | Admin | Moderator | Member |
|--------|-------|-------|-----------|--------|
| Post | ✅ | ✅ | ✅ | ✅ |
| Invite | ✅ | ✅ | ❌ | ❌ |
| Manage Members | ✅* | ✅ | ⚠️** | ❌ |
| Remove Members | ✅ | ✅ | ⚠️** | ❌ |
| Assign Admin | ✅ | ❌ | ❌ | ❌ |
| Delete Group | ✅ | ❌ | ❌ | ❌ |

*Owner can do everything
**Moderators can remove regular members only

---

## 📊 Database Tables

The system uses these tables:
- `community_groups` - Group metadata
- `group_members` - Membership and roles
- `group_posts` - Discussions
- `group_invitations` - Pending invitations

---

## 🚀 Example Workflows

### Workflow 1: Create Breed-Specific Group
1. Create group "German Shepherd Breeders" (private)
2. Invite experienced breeders via email
3. They accept invitations
4. Set them to Admin role
5. Admins can then invite more breeders
6. Private space to discuss breeding practices

### Workflow 2: Location-Based Farmers
1. Create "Central Valley Farmers" (public)
2. Farmers discover and join
3. Share local knowledge, buy/sell equipment
4. Promote active members to Moderator
5. Community self-moderates

### Workflow 3: Professional Vets Network
1. Create "Veterinary Professionals" (private)
2. Invite vet colleagues
3. Share case studies safely
4. Keep discussion professional

---

## ⚡ Quick Actions

**Create Group**: Groups → + Create Group

**Manage Group**: Open group → Manage Group (if admin)

**Invite Members**: Manage Group → Enter email → Send Invite

**Promote Member**: Manage Group → Select role dropdown → Choose role

**Accept Invitation**: Invitations → Accept button

**Remove Member**: Manage Group → Remove button

---

## 🔧 Admin Commands

- **User Management**: Admin Dashboard → Users
- **Moderation**: Admin Dashboard → Groups
- **Delete Group**: Groups Management → Delete button
- **View Stats**: Admin Dashboard (main stats panel)

---

## 💡 Tips

✨ **For Group Owners:**
- Set group privacy based on content sensitivity
- Promote trusted members to Admin
- Use descriptive group names and descriptions
- Keep group focused on theme

✨ **For Members:**
- Join relevant groups in your area/breed
- Contribute quality posts
- Be respectful of private group settings
- Accept invitations to expand your network

✨ **For Admins:**
- Monitor group growth in Groups management
- Check for inappropriate content
- Enforce community guidelines
- Support group owners with moderation

---

**Last Updated**: April 14, 2026
**Version**: 1.0 - Complete Groups Feature
