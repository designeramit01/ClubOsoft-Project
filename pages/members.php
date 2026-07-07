<?php
// pages/members.php

// 1. Get Filter Values from URL (GET parameters)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$roleFilter = isset($_GET['role']) ? trim($_GET['role']) : '';
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';

// 2. Build the Dynamic SQL Query
$sql = "SELECT * FROM members WHERE 1=1";
$params = [];

if ($search !== '') {
  // Teeno fields ke liye alag-alag placeholders use kiye hain
  $sql .= " AND (full_name LIKE :search1 OR mobile_number LIKE :search2 OR member_id LIKE :search3)";
  $params[':search1'] = "%$search%";
  $params[':search2'] = "%$search%";
  $params[':search3'] = "%$search%";
}

if ($roleFilter !== '') {
  $sql .= " AND member_type = :role";
  $params[':role'] = $roleFilter;
}

if ($statusFilter !== '') {
  $sql .= " AND status = :status";
  $params[':status'] = $statusFilter;
}

$sql .= " ORDER BY created_at DESC";

// 3. Execute the Query
try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $members = $stmt->fetchAll();
} catch (PDOException $e) {
  // Agar query mein koi dikkat hogi, toh ye line error bata degi
  die("<div style='padding: 20px; color: red;'><strong>Database Error:</strong> " . $e->getMessage() . "<br><strong>SQL:</strong> " . $sql . "</div>");
}

// 4. Calculate quick stats for the dashboard cards
$totalMembers = count($members);
$activeMembers = 0;
$pendingMembers = 0;

foreach ($members as $member) {
  $memStatus = $member['status'] ?? 'Pending';
  if ($memStatus === 'Active') $activeMembers++;
  if ($memStatus === 'Pending') $pendingMembers++;
}
?>

<section class="club-page club-page--active">
  <div class="club-page__header">
    <div>
      <h1 class="club-page__title">Members</h1>
      <p class="club-page__subtitle">Manage member profiles, categories and renewals</p>
    </div>
    <div class="club-page__actions">
      <a href="index.php?page=add-member" class="club-btn" style="text-decoration: none;">
        <i class="bi bi-person-plus"></i>
        Add Member
      </a>
    </div>
  </div>

  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div style="background: #E8F5E9; color: #2E7D32; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
      <i class="bi bi-check-circle-fill" style="margin-right: 8px;"></i> Member successfully deleted.
    </div>
  <?php endif; ?>
  <!-- Stats Cards -->
  <div class="club-grid club-grid--summary">
    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Filtered Members</span>
      </div>
      <h2 class="club-card__value"><?= htmlspecialchars($totalMembers) ?></h2>
    </article>

    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Active (in view)</span>
        <span class="club-chip club-chip--lime">Current</span>
      </div>
      <h2 class="club-card__value"><?= htmlspecialchars($activeMembers) ?></h2>
    </article>

    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Pending (in view)</span>
        <span class="club-chip club-chip--purple">Review</span>
      </div>
      <h2 class="club-card__value"><?= htmlspecialchars($pendingMembers) ?></h2>
    </article>
  </div>

  <!-- Search & Filters Section -->
  <div class="club-card" style="margin-bottom: 20px;">
    <!-- Form added for GET request -->
    <form action="index.php" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center; width: 100%;">
      <!-- Required hidden field to keep us on the members page -->
      <input type="hidden" name="page" value="members">

      <input type="text" name="search" class="club-select" placeholder="Search by Name, Phone, ID..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; min-width: 250px;">

      <select name="role" class="club-select">
        <option value="">All Roles</option>
        <option value="Life Member" <?= $roleFilter === 'Life Member' ? 'selected' : '' ?>>Life Member</option>
        <option value="General Member" <?= $roleFilter === 'General Member' ? 'selected' : '' ?>>General Member</option>
        <option value="Executive Member" <?= $roleFilter === 'Executive Member' ? 'selected' : '' ?>>Executive Member</option>
        <option value="Committee Member" <?= $roleFilter === 'Committee Member' ? 'selected' : '' ?>>Committee Member</option>
        <option value="Volunteer" <?= $roleFilter === 'Volunteer' ? 'selected' : '' ?>>Volunteer</option>
      </select>

      <select name="status" class="club-select">
        <option value="">All Statuses</option>
        <option value="Active" <?= $statusFilter === 'Active' ? 'selected' : '' ?>>Active</option>
        <option value="Pending" <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Expired" <?= $statusFilter === 'Expired' ? 'selected' : '' ?>>Expired</option>
        <option value="Suspended" <?= $statusFilter === 'Suspended' ? 'selected' : '' ?>>Suspended</option>
        <option value="Inactive" <?= $statusFilter === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>

      <button type="submit" class="club-btn club-btn--outline">
        <i class="bi bi-funnel"></i> Filter
      </button>

      <!-- Clear filter button appears only when filters are active -->
      <?php if ($search !== '' || $roleFilter !== '' || $statusFilter !== ''): ?>
        <a href="index.php?page=members" class="club-btn club-btn--ghost" style="text-decoration: none;">
          <i class="bi bi-x-circle"></i> Clear
        </a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Members Table -->
  <div class="club-card">
    <header class="club-card__header">
      <div>
        <h2 class="club-card__title">Member List</h2>
      </div>
    </header>

    <div class="club-table-wrapper">
      <table class="club-table">
        <thead>
          <tr>
            <th>Member ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($members) > 0): ?>
            <?php foreach ($members as $member): ?>
              <tr>
                <td><strong><?= htmlspecialchars($member['member_id']) ?></strong></td>
                <td>
                  <div class="club-table__user">
                    <div class="club-table__avatar">
                      <?= strtoupper(substr($member['full_name'], 0, 2)) ?>
                    </div>
                    <span><?= htmlspecialchars($member['full_name']) ?></span>
                  </div>
                </td>
                <td><?= htmlspecialchars($member['mobile_number']) ?></td>
                <td><?= htmlspecialchars($member['member_type']) ?></td>
                <td>
                  <?php
                  // Status Fallback to 'Pending' if DB value is empty
                  $memStatus = $member['status'] ?: 'Pending';

                  // Default styling
                  $badgeClass = 'club-badge--muted';

                  if ($memStatus === 'Active') {
                    $badgeClass = 'club-badge--success';
                  } elseif ($memStatus === 'Pending') {
                    $badgeClass = 'club-badge--purple';
                  } elseif ($memStatus === 'Expired' || $memStatus === 'Suspended') {
                    // Inline styles applied just in case CSS class is missing
                    $badgeClass = 'club-badge--danger';
                  }
                  ?>
                  <span class="club-badge <?= $badgeClass ?>" <?= ($badgeClass === 'club-badge--danger') ? 'style="background: #FFEBEE; color: #C62828;"' : '' ?>>
                    <?= htmlspecialchars($memStatus) ?>
                  </span>
                </td>
                <td>
                  <div style="display: flex; gap: 5px;">
                    <a href="index.php?page=member-details&id=<?= $member['id'] ?>" class="club-table__action-btn" title="View Profile">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="index.php?page=edit-member&id=<?= $member['id'] ?>" class="club-table__action-btn" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="index.php?page=delete-member&id=<?= $member['id'] ?>" class="club-table__action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this member permanently?');">
                      <i class="bi bi-trash" style="color: #C62828;"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align: center; padding: 40px; color: var(--club-text-secondary);">
                <i class="bi bi-search" style="font-size: 2rem; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                No members found matching your filters.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>