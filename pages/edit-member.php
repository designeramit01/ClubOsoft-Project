<?php
// pages/edit-member.php

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div style='padding: 20px; text-align: center;'><h3>Error: Member ID missing.</h3><a href='index.php?page=members' class='club-btn'>Go Back</a></div>";
    return;
}

$memberId = (int) $_GET['id'];
$successMessage = '';
$errorMessage = '';

// Handle Form Submission (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "UPDATE members SET 
            full_name = :full_name, 
            father_husband_name = :father_husband_name, 
            dob = :dob, 
            gender = :gender, 
            blood_group = :blood_group, 
            mobile_number = :mobile_number, 
            whatsapp_number = :whatsapp_number, 
            email = :email, 
            house_no = :house_no, 
            street = :street, 
            area = :area, 
            city = :city, 
            district = :district, 
            state = :state, 
            pin_code = :pin_code, 
            national_id = :national_id, 
            voter_id = :voter_id, 
            occupation = :occupation, 
            member_type = :member_type, 
            status = :status 
            WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':full_name' => $_POST['full_name'],
            ':father_husband_name' => $_POST['father_husband_name'] ?? null,
            ':dob' => $_POST['dob'] ?? null,
            ':gender' => $_POST['gender'] ?? null,
            ':blood_group' => $_POST['blood_group'] ?? null,
            ':mobile_number' => $_POST['mobile_number'],
            ':whatsapp_number' => $_POST['whatsapp_number'] ?? null,
            ':email' => $_POST['email'] ?? null,
            ':house_no' => $_POST['house_no'] ?? null,
            ':street' => $_POST['street'] ?? null,
            ':area' => $_POST['area'] ?? null,
            ':city' => $_POST['city'] ?? null,
            ':district' => $_POST['district'] ?? null,
            ':state' => $_POST['state'] ?? null,
            ':pin_code' => $_POST['pin_code'] ?? null,
            ':national_id' => $_POST['national_id'] ?? null,
            ':voter_id' => $_POST['voter_id'] ?? null,
            ':occupation' => $_POST['occupation'] ?? null,
            ':member_type' => $_POST['member_type'],
            ':status' => $_POST['status'],
            ':id' => $memberId
        ]);

        $successMessage = "Member profile updated successfully!";
    } catch (\PDOException $e) {
        $errorMessage = "Error updating member: " . $e->getMessage();
    }
}

// Fetch existing member data (GET)
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$memberId]);
$member = $stmt->fetch();

if (!$member) {
    echo "<div style='padding: 20px; text-align: center;'><h3>Error: Member not found.</h3><a href='index.php?page=members' class='club-btn'>Go Back</a></div>";
    return;
}
?>

<style>
  .club-input {
    width: 100%;
    border-radius: var(--club-radius-sm);
    border: 1px solid var(--club-border-light);
    padding: 14px 16px;
    font-size: 1rem;
    background: #FFFFFF;
    transition: all var(--club-transition);
    outline: none;
  }
  .club-input:focus {
    border-color: var(--club-primary);
    box-shadow: 0 0 0 3px rgba(98, 0, 234, 0.08);
  }
  .club-label {
    display: block;
    margin-bottom: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--club-text-main);
  }
  .club-form-group { margin-bottom: 20px; }
  .club-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 0 20px;
  }
</style>

<section class="club-page club-page--active">
  <div class="club-page__header">
    <div>
      <h1 class="club-page__title">Edit Member</h1>
      <p class="club-page__subtitle">Update profile details for <?= htmlspecialchars($member['member_id']) ?></p>
    </div>
    <div class="club-page__actions">
      <a href="index.php?page=member-details&id=<?= $memberId ?>" class="club-btn club-btn--outline" style="text-decoration: none;">
        <i class="bi bi-arrow-left"></i> Back to Profile
      </a>
    </div>
  </div>

  <?php if ($successMessage): ?>
    <div style="background: #E8F5E9; color: #2E7D32; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <i class="bi bi-check-circle-fill" style="margin-right: 8px;"></i> <?= $successMessage ?>
    </div>
  <?php endif; ?>

  <?php if ($errorMessage): ?>
    <div style="background: #FFEBEE; color: #C62828; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <i class="bi bi-exclamation-triangle-fill" style="margin-right: 8px;"></i> <?= $errorMessage ?>
    </div>
  <?php endif; ?>

  <form action="index.php?page=edit-member&id=<?= $memberId ?>" method="POST">
    <div class="club-stack">
        
      <div class="club-card">
        <h2 class="club-card__title" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--club-border-light);">
            <i class="bi bi-person-badge" style="color: var(--club-primary); margin-right: 8px;"></i> Basic Information
        </h2>
        
        <div class="club-form-grid">
            <div class="club-form-group">
                <label class="club-label">Auto Member ID (Cannot be changed)</label>
                <input type="text" class="club-input" value="<?= htmlspecialchars($member['member_id']) ?>" disabled style="background: var(--club-bg-muted); font-weight: bold;">
            </div>
            <div class="club-form-group">
                <label class="club-label">Full Name <span style="color: red;">*</span></label>
                <input type="text" name="full_name" class="club-input" required value="<?= htmlspecialchars($member['full_name']) ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Father/Husband Name</label>
                <input type="text" name="father_husband_name" class="club-input" value="<?= htmlspecialchars($member['father_husband_name'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Date of Birth</label>
                <input type="date" name="dob" class="club-input" value="<?= htmlspecialchars($member['dob'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Gender</label>
                <select name="gender" class="club-input">
                    <option value="">Select Gender</option>
                    <option value="Male" <?= $member['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $member['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other" <?= $member['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="club-form-group">
                <label class="club-label">Blood Group</label>
                <input type="text" name="blood_group" class="club-input" value="<?= htmlspecialchars($member['blood_group'] ?? '') ?>">
            </div>
        </div>
      </div>

      <div class="club-card">
        <h2 class="club-card__title" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--club-border-light);">
            <i class="bi bi-telephone" style="color: var(--club-primary); margin-right: 8px;"></i> Contact Details
        </h2>
        
        <div class="club-form-grid">
            <div class="club-form-group">
                <label class="club-label">Mobile Number <span style="color: red;">*</span></label>
                <input type="tel" name="mobile_number" class="club-input" required value="<?= htmlspecialchars($member['mobile_number']) ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">WhatsApp Number</label>
                <input type="tel" name="whatsapp_number" class="club-input" value="<?= htmlspecialchars($member['whatsapp_number'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Email Address</label>
                <input type="email" name="email" class="club-input" value="<?= htmlspecialchars($member['email'] ?? '') ?>">
            </div>
            <div class="club-form-group" style="grid-column: 1 / -1;">
                <label class="club-label">Street / Area</label>
                <input type="text" name="street" class="club-input" value="<?= htmlspecialchars($member['street'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">City</label>
                <input type="text" name="city" class="club-input" value="<?= htmlspecialchars($member['city'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">State</label>
                <input type="text" name="state" class="club-input" value="<?= htmlspecialchars($member['state'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">PIN Code</label>
                <input type="text" name="pin_code" class="club-input" value="<?= htmlspecialchars($member['pin_code'] ?? '') ?>">
            </div>
        </div>
      </div>

      <div class="club-card">
        <h2 class="club-card__title" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--club-border-light);">
            <i class="bi bi-shield-check" style="color: var(--club-primary); margin-right: 8px;"></i> Membership Info
        </h2>
        
        <div class="club-form-grid">
            <div class="club-form-group">
                <label class="club-label">Aadhar Number</label>
                <input type="text" name="national_id" class="club-input" value="<?= htmlspecialchars($member['national_id'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Occupation</label>
                <input type="text" name="occupation" class="club-input" value="<?= htmlspecialchars($member['occupation'] ?? '') ?>">
            </div>
            <div class="club-form-group">
                <label class="club-label">Member Type <span style="color: red;">*</span></label>
                <select name="member_type" class="club-input" required>
                    <option value="General Member" <?= $member['member_type'] === 'General Member' ? 'selected' : '' ?>>General Member</option>
                    <option value="Life Member" <?= $member['member_type'] === 'Life Member' ? 'selected' : '' ?>>Life Member</option>
                    <option value="Executive Member" <?= $member['member_type'] === 'Executive Member' ? 'selected' : '' ?>>Executive Member</option>
                    <option value="Committee Member" <?= $member['member_type'] === 'Committee Member' ? 'selected' : '' ?>>Committee Member</option>
                    <option value="Volunteer" <?= $member['member_type'] === 'Volunteer' ? 'selected' : '' ?>>Volunteer</option>
                </select>
            </div>
            <div class="club-form-group">
                <label class="club-label">Account Status</label>
                <select name="status" class="club-input" required>
                    <option value="Pending" <?= $member['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Active" <?= $member['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Suspended" <?= $member['status'] === 'Suspended' ? 'selected' : '' ?>>Suspended</option>
                    <option value="Expired" <?= $member['status'] === 'Expired' ? 'selected' : '' ?>>Expired</option>
                    <option value="Inactive" <?= $member['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
          <a href="index.php?page=member-details&id=<?= $memberId ?>" class="club-btn club-btn--ghost" style="text-decoration: none;">Cancel</a>
          <button type="submit" class="club-btn club-btn--lime" style="padding: 12px 30px; font-size: 1rem;">
              <i class="bi bi-save"></i> Update Profile
          </button>
      </div>

    </div>
  </form>
</section>