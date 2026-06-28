<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-user-gear text-info me-2"></i>Profile Settings</h2>
        <p class="text-secondary">Keep your contact coordinates and target fitness goals up to date.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card glass-panel p-5 border-0">
            <form id="profileForm" enctype="multipart/form-data">
                <?= CSRF::input() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-custom" value="<?= $profile['name'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Email Address (Read Only)</label>
                        <input type="email" class="form-control form-control-custom" value="<?= $profile['email'] ?>" readonly style="opacity: 0.6">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Phone Number</label>
                        <input type="tel" name="phone" class="form-control form-control-custom" value="<?= $profile['phone'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Date of Birth</label>
                        <input type="date" name="dob" class="form-control form-control-custom" value="<?= $profile['dob'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Gender</label>
                        <select name="gender" class="form-select form-select-custom form-control-custom">
                            <option value="Male" <?= ($profile['gender'] === 'Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($profile['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($profile['gender'] === 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Emergency Contact Info</label>
                        <input type="text" name="emergency_contact" class="form-control form-control-custom" value="<?= $profile['emergency_contact'] ?>" placeholder="Name (+1-555-...)">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">Physical Address</label>
                        <input type="text" name="address" class="form-control form-control-custom" value="<?= $profile['address'] ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">Fitness Goal / Objectives Description</label>
                        <textarea name="fitness_goal" rows="3" class="form-control form-control-custom" placeholder="Describe what you want to achieve..."><?= $profile['fitness_goal'] ?></textarea>
                    </div>
                    
                    <hr class="border-secondary my-4">
                    
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Upload New Avatar Photo</label>
                        <input type="file" name="avatar" accept="image/*" class="form-control form-control-custom">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Change Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="••••••••">
                    </div>
                    
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-neon-blue px-5 py-3"><i class="fa-solid fa-floppy-disk me-2"></i>Save Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card glass-panel p-4 border-0 text-center">
            <img src="<?= $profile['avatar'] ?>" alt="<?= $profile['name'] ?>" class="rounded-circle border border-secondary mx-auto mb-3" style="width: 140px; height: 140px; object-fit: cover;">
            <h5 class="text-white mb-0"><?= $profile['name'] ?></h5>
            <small class="text-secondary">Member since: <?= date('M Y', strtotime($profile['created_at'])) ?></small>
        </div>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
