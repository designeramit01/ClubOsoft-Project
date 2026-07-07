<?php
// pages/dashboard.php

// 1. Fetch Summary Stats
// Total Members
$stmt = $pdo->query("SELECT COUNT(*) FROM members");
$totalMembers = $stmt->fetchColumn();

// Active Members
$stmt = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'");
$activeMembers = $stmt->fetchColumn();

// Pending Approvals
$stmt = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Pending'");
$pendingMembers = $stmt->fetchColumn();

// Total Events (We will make this dynamic when we build the Events module)
$totalEvents = 0; 
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM events");
    $totalEvents = $stmt->fetchColumn();
} catch (PDOException $e) {
    // If events table is not ready yet, it will ignore the error
}

// 2. Fetch Recent Registrations (Latest 5 members)
$stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC LIMIT 5");
$recentMembers = $stmt->fetchAll();
?>

<section class="club-page club-page--active" id="page-dashboard">
  <div class="club-page__header">
    <div>
      <h1 class="club-page__title">Dashboard</h1>
      <p class="club-page__subtitle">Overview of members, events, pujas and donations.</p>
    </div>
    <div class="club-page__actions">
      <a href="index.php?page=dashboard" class="club-btn club-btn--outline" style="text-decoration: none;">
        <i class="bi bi-arrow-clockwise"></i>
        Refresh
      </a>
      <button class="club-btn">
        <i class="bi bi-download"></i>
        Export
      </button>
    </div>
  </div>

  <div class="club-grid club-grid--summary">
    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Total Members</span>
        <span class="club-chip club-chip--lime">Overall</span>
      </div>
      <h2 class="club-card__value"><?= number_format($totalMembers) ?></h2>
      <p class="club-card__meta">Registered in system</p>
    </article>

    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Active Members</span>
        <span class="club-chip club-chip--purple">Current</span>
      </div>
      <h2 class="club-card__value"><?= number_format($activeMembers) ?></h2>
      <p class="club-card__meta">Approved memberships</p>
    </article>

    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Pending Approvals</span>
        <span class="club-chip club-chip--muted">Review</span>
      </div>
      <h2 class="club-card__value"><?= number_format($pendingMembers) ?></h2>
      <p class="club-card__meta">Awaiting confirmation</p>
    </article>

    <article class="club-card club-card--summary">
      <div class="club-card__top">
        <span class="club-card__label">Upcoming Events</span>
        <span class="club-chip club-chip--ongoing">Soon</span>
      </div>
      <h2 class="club-card__value"><?= number_format($totalEvents) ?></h2>
      <p class="club-card__meta">Scheduled activities</p>
    </article>
  </div>

  <div class="club-grid club-grid--charts">
    <section class="club-card club-card--chart">
      <header class="club-card__header">
        <div>
          <h2 class="club-card__title">Monthly Activity</h2>
          <p class="club-card__subtitle">Members join, renewals & donations</p>
        </div>
      </header>
      <div class="club-chart-placeholder" data-chart="activity">
        <i class="bi bi-graph-up" style="font-size: 2rem; opacity: 0.3; margin-right: 8px;"></i>
        Chart will be generated here
      </div>
    </section>

    <section class="club-card club-card--chart">
      <header class="club-card__header">
        <div>
          <h2 class="club-card__title">Events & Puja Count</h2>
          <p class="club-card__subtitle">Monthly breakdown</p>
        </div>
      </header>
      <div class="club-chart-placeholder" data-chart="events">
        <i class="bi bi-bar-chart" style="font-size: 2rem; opacity: 0.3; margin-right: 8px;"></i>
        Chart will be generated here
      </div>
    </section>
  </div>

  <div class="club-grid club-grid--content">
    <section class="club-card club-card--table">
      <header class="club-card__header">
        <div>
          <h2 class="club-card__title">Recent Registrations</h2>
          <p class="club-card__subtitle">Latest members added to the system</p>
        </div>
        <a href="index.php?page=members" class="club-btn club-btn--ghost" style="text-decoration: none;">
          View all
          <i class="bi bi-arrow-right"></i>
        </a>
      </header>
      
      <div class="club-table-wrapper">
        <table class="club-table">
          <thead>
            <tr>
              <th>Member</th>
              <th>Category</th>
              <th>Joined</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($recentMembers) > 0): ?>
                <?php foreach ($recentMembers as $member): ?>
                <tr>
                  <td>
                    <div class="club-table__user">
                      <div class="club-table__avatar">
                          <?= strtoupper(substr($member['full_name'], 0, 2)) ?>
                      </div>
                      <span><?= htmlspecialchars($member['full_name']) ?></span>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($member['member_type']) ?></td>
                  <td><?= date('d M Y', strtotime($member['created_at'])) ?></td>
                  <td>
                      <?php 
                      $badgeClass = 'club-badge--muted';
                      if ($member['status'] === 'Active') $badgeClass = 'club-badge--success';
                      if ($member['status'] === 'Pending') $badgeClass = 'club-badge--purple';
                      if ($member['status'] === 'Expired') $badgeClass = 'club-badge--danger';
                      ?>
                      <span class="club-badge <?= $badgeClass ?>"><?= htmlspecialchars($member['status']) ?></span>
                  </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">No recent registrations found.</td>
                </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <div class="club-stack">
      <section class="club-card club-card--cta">
        <div class="club-cta__content">
          <h2 class="club-cta__title">Manage the next Event</h2>
          <p class="club-cta__text">
            Create schedules, assign volunteers and track offerings in one view.
          </p>
          <a href="index.php?page=events" class="club-btn club-btn--lime" style="text-decoration: none;">
            <i class="bi bi-calendar-plus"></i> Go to Events
          </a>
        </div>
      </section>

      <section class="club-card club-card--quick-actions">
        <h2 class="club-card__title">Quick Actions</h2>
        <div class="club-quick-actions">
          <a href="index.php?page=add-member" class="club-chip-action" style="text-decoration: none; color: inherit;">
            <i class="bi bi-person-plus"></i> Add Member
          </a>
          <button class="club-chip-action">
            <i class="bi bi-calendar-plus"></i> Add Event
          </button>
          <button class="club-chip-action">
            <i class="bi bi-cloud-upload"></i> Upload Gallery
          </button>
          <button class="club-chip-action">
            <i class="bi bi-cash-stack"></i> Record Payment
          </button>
        </div>
      </section>
    </div>
  </div>
</section>