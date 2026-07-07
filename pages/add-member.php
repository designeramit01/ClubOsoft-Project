<?php
// pages/add-member.php

$successMessage = '';
$errorMessage = '';

// Generate Auto Member ID (Format: CLUB2026-001)
$currentYear = date('Y');
$prefix = "CLUB" . $currentYear . "-";

$stmt = $pdo->prepare("SELECT member_id FROM members WHERE member_id LIKE ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$prefix . '%']);
$lastMember = $stmt->fetch();

if ($lastMember) {
    // Extract last 3 digits and increment
    $lastNumber = (int) substr($lastMember['member_id'], -3);
    $newNumber = $lastNumber + 1;
} else {
    $newNumber = 1; // Start fresh for the year
}
$autoMemberId = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "INSERT INTO members (
            member_id, full_name, father_husband_name, dob, gender, blood_group, 
            mobile_number, whatsapp_number, email, 
            house_no, street, area, city, district, state, pin_code, 
            national_id, voter_id, occupation, member_type, join_date, status
        ) VALUES (
            :member_id, :full_name, :father_husband_name, :dob, :gender, :blood_group,
            :mobile_number, :whatsapp_number, :email,
            :house_no, :street, :area, :city, :district, :state, :pin_code,
            :national_id, :voter_id, :occupation, :member_type, :join_date, :status
        )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':member_id' => $autoMemberId,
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
            ':join_date' => $_POST['join_date'] ?? date('Y-m-d'),
            ':status' => 'Pending' // Default status
        ]);

        $successMessage = "Member " . htmlspecialchars($_POST['full_name']) . " added successfully with ID: " . $autoMemberId;
        
        // Regenerate ID for the next entry to avoid confusion on the form
        $newNumber++;
        $autoMemberId = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        
    } catch (\PDOException $e) {
        $errorMessage = "Error adding member: " . $e->getMessage();
    }
}
?>

<style>
  .club-input {
    width: 100%;
    border-radius: var(--club-radius-sm);
    border: 1px solid var(--club-border-light);
    padding: 14px 16px; /* Large padding for touch targets */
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
      <h1 class="club-page__title">Add New Member</h1>
      <p class="club-page__subtitle">Register a new club member to the database</p>
    </div>
    <div class="club-page__actions">
      <a href="index.php?page=members" class="club-btn club-btn--outline" style="text-decoration: none;">
        <i class="bi bi-arrow-left"></i> Back to List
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

  <form action="index.php?page=add-member" method="POST" enctype="multipart/form-data">
    <div class="club-stack">
        
      <div class="club-card">
        <h2 class="club-card__title" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--club-border-light);">
            <i class="bi bi-person-badge" style="color: var(--club-primary); margin-right: 8px;"></i> Basic Information
        </h2>
        
        <div class="club-form-grid">
            <div class="club-form-group">
                <label class="club-label">Auto Member ID</label>
                <input type="text" class="club-input" value="<?= $autoMemberId ?>" disabled style="background: var(--club-bg-muted); font-weight: bold;">
            </div>
            <div class="club-form-group">
                <label class="club-label">Full Name <span style="color: red;">*</span></label>
                <input type="text" name="full_name" class="club-input" required placeholder="Enter full name">
            </div>
            <div class="club-form-group">
                <label class="club-label">Father/Husband Name</label>
                <input type="text" name="father_husband_name" class="club-input" placeholder="Enter relative's name">
            </div>
            <div class="club-form-group">
                <label class="club-label">Date of Birth</label>
                <input type="date" name="dob" class="club-input">
            </div>
            <div class="club-form-group">
                <label class="club-label">Gender</label>
                <select name="gender" class="club-input">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="club-form-group">
                <label class="club-label">Blood Group</label>
                <input type="text" name="blood_group" class="club-input" placeholder="e.g., O+, B-">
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
                <input type="tel" name="mobile_number" class="club-input" required placeholder="10-digit mobile number">
            </div>
            <div class="club-form-group">
                <label class="club-label">WhatsApp Number</label>
                <input type="tel" name="whatsapp_number" class="club-input" placeholder="If different from mobile">
            </div>
            <div class="club-form-group">
                <label class="club-label">Email Address</label>
                <input type="email" name="email" class="club-input" placeholder="Email (Optional)">
            </div>
            <div class="club-form-group" style="grid-column: 1 / -1;">
                <label class="club-label">Street / Area</label>
                <input type="text" name="street" class="club-input" placeholder="Street name and area">
            </div>
            <div class="club-form-group">
                <label class="club-label">City</label>
                <input type="text" name="city" class="club-input" placeholder="City">
            </div>
            <div class="club-form-group">
                <label class="club-label">State</label>
                <input type="text" name="state" class="club-input" placeholder="State">
            </div>
            <div class="club-form-group">
                <label class="club-label">PIN Code</label>
                <input type="text" name="pin_code" class="club-input" placeholder="6-digit PIN">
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
                <input type="text" name="national_id" class="club-input" placeholder="12-digit Aadhar">
            </div>
            <div class="club-form-group">
                <label class="club-label">Occupation</label>
                <input type="text" name="occupation" class="club-input" placeholder="E.g., Business, Salaried">
            </div>
            <div class="club-form-group">
                <label class="club-label">Member Type <span style="color: red;">*</span></label>
                <select name="member_type" class="club-input" required>
                    <option value="General Member">General Member</option>
                    <option value="Life Member">Life Member</option>
                    <option value="Executive Member">Executive Member</option>
                    <option value="Committee Member">Committee Member</option>
                    <option value="Volunteer">Volunteer</option>
                </select>
            </div>
            <div class="club-form-group">
                <label class="club-label">Join Date</label>
                <input type="date" name="join_date" class="club-input" value="<?= date('Y-m-d') ?>">
            </div>
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
          <a href="index.php?page=members" class="club-btn club-btn--ghost" style="text-decoration: none;">Cancel</a>
          <button type="submit" class="club-btn club-btn--lime" style="padding: 12px 30px; font-size: 1rem;">
              <i class="bi bi-save"></i> Save Member
          </button>
      </div>

    </div>
  </form>
</section>