<?php
// pages/member-details.php

// Check if ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div style='padding: 20px; text-align: center;'><h3>Error: Member ID missing.</h3><a href='index.php?page=members' class='club-btn'>Go Back</a></div>";
    return;
}

$memberId = (int) $_GET['id'];

// Fetch member data
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$memberId]);
$member = $stmt->fetch();

if (!$member) {
    echo "<div style='padding: 20px; text-align: center;'><h3>Error: Member not found.</h3><a href='index.php?page=members' class='club-btn'>Go Back</a></div>";
    return;
}

// Determine status badge color
$badgeClass = 'club-badge--muted';
if ($member['status'] === 'Active') $badgeClass = 'club-badge--success';
if ($member['status'] === 'Pending') $badgeClass = 'club-badge--purple';
if ($member['status'] === 'Expired') $badgeClass = 'club-badge--danger'; // Add this class to your CSS if not present
?>

<section class="club-page club-page--active">
    <div class="club-page__header">
        <div>
            <h1 class="club-page__title">Member Profile</h1>
            <p class="club-page__subtitle">ID: <?= htmlspecialchars($member['member_id']) ?></p>
        </div>
        <div class="club-page__actions">
            <a href="index.php?page=members" class="club-btn club-btn--outline" style="text-decoration: none;">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <a href="index.php?page=edit-member&id=<?= $memberId ?>" class="club-btn club-btn--lime" style="text-decoration: none;">
                <i class="bi bi-pencil"></i> Edit Profile
            </a>
            <button class="club-btn club-btn--outline" style="color: #d32f2f; border-color: #d32f2f;">
                <i class="bi bi-pause-circle"></i> Suspend
            </button>
        </div>
    </div>

    <div class="club-grid club-grid--content">

        <div class="club-stack">
            <div class="club-card" style="text-align: center;">
                <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--club-primary), #7C4DFF); color: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: bold; margin: 0 auto 16px;">
                    <?= strtoupper(substr($member['full_name'], 0, 2)) ?>
                </div>
                <h2 style="margin: 0 0 4px; font-size: 1.4rem; color: var(--club-text-main);"><?= htmlspecialchars($member['full_name']) ?></h2>
                <p style="margin: 0 0 12px; color: var(--club-text-secondary);"><?= htmlspecialchars($member['occupation'] ?? 'No Occupation Listed') ?></p>

                <div style="margin-bottom: 20px;">
                    <span class="club-badge <?= $badgeClass ?>" style="font-size: 0.85rem; padding: 6px 16px;"><?= htmlspecialchars($member['status']) ?></span>
                </div>

                <div style="text-align: left; border-top: 1px solid var(--club-border-light); padding-top: 16px;">
                    <div style="margin-bottom: 12px;">
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Member Type</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['member_type']) ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Join Date</span>
                        <strong style="color: var(--club-text-main);"><?= date('d M Y', strtotime($member['join_date'])) ?></strong>
                    </div>
                </div>
            </div>

            <div class="club-card">
                <h3 style="margin: 0 0 12px; font-size: 1rem;">Quick Actions</h3>
                <div class="club-stack member-details-actbtn" style="gap: 10px;">
                    <button class="club-btn club-btn--outline" style="width: 100%; justify-content: center;">
                        <i class="bi bi-printer"></i> Print ID Card
                    </button>
                    <button class="club-btn club-btn--outline" style="width: 100%; justify-content: center;">
                        <i class="bi bi-cash"></i> Record Payment
                    </button>
                </div>
            </div>
        </div>

        <div class="club-stack">

            <div class="club-card">
                <div class="club-card__header">
                    <h2 class="club-card__title"><i class="bi bi-person-lines-fill" style="color: var(--club-primary); margin-right: 8px;"></i> Contact & Personal Details</h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Mobile Number</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['mobile_number']) ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">WhatsApp Number</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['whatsapp_number'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Email</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['email'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Blood Group</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['blood_group'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Gender</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['gender'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Date of Birth</span>
                        <strong style="color: var(--club-text-main);"><?= $member['dob'] ? date('d M Y', strtotime($member['dob'])) : 'N/A' ?></strong>
                    </div>
                </div>
            </div>

            <div class="club-card">
                <div class="club-card__header">
                    <h2 class="club-card__title"><i class="bi bi-geo-alt-fill" style="color: var(--club-primary); margin-right: 8px;"></i> Address Information</h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div style="grid-column: 1 / -1;">
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">Street / Area</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['street'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">City</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['city'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">State</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['state'] ?: 'N/A') ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--club-text-secondary); display: block;">PIN Code</span>
                        <strong style="color: var(--club-text-main);"><?= htmlspecialchars($member['pin_code'] ?: 'N/A') ?></strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>