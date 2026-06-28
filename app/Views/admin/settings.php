<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-gears text-warning me-2"></i>System Settings</h2>
        <p class="text-secondary">Modify gym branding names, contact points, currencies, and tax rates.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="card glass-panel p-5 border-0">
            <h5 class="text-white mb-4">Branding & Contact Info</h5>
            
            <form id="adminSettingsForm">
                <?= CSRF::input() ?>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Gym Brand Name</label>
                        <input type="text" name="gym_name" class="form-control form-control-custom" value="<?= $settings['gym_name'] ?? 'Apex Gym' ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Contact Email</label>
                        <input type="email" name="gym_email" class="form-control form-control-custom" value="<?= $settings['gym_email'] ?? 'contact@apexgym.com' ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Phone Number</label>
                        <input type="tel" name="gym_phone" class="form-control form-control-custom" value="<?= $settings['gym_phone'] ?? '+1 (555) 123-4567' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Currency</label>
                        <input type="text" name="currency" class="form-control form-control-custom" value="<?= $settings['currency'] ?? '$' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" class="form-control form-control-custom" value="<?= $settings['tax_rate'] ?? '8.25' ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">Physical Address</label>
                        <input type="text" name="gym_address" class="form-control form-control-custom" value="<?= $settings['gym_address'] ?? '101 Fitness Boulevard' ?>" required>
                    </div>

                    <h5 class="text-white mt-4 mb-2"><i class="fa-solid fa-share-nodes text-info me-2"></i>Social Media Links</h5>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Facebook Page URL</label>
                        <input type="url" name="social_facebook" class="form-control form-control-custom" value="<?= $settings['social_facebook'] ?? 'https://facebook.com' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Twitter Profile URL</label>
                        <input type="url" name="social_twitter" class="form-control form-control-custom" value="<?= $settings['social_twitter'] ?? 'https://twitter.com' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Instagram Profile URL</label>
                        <input type="url" name="social_instagram" class="form-control form-control-custom" value="<?= $settings['social_instagram'] ?? 'https://instagram.com' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">YouTube Channel URL</label>
                        <input type="url" name="social_youtube" class="form-control form-control-custom" value="<?= $settings['social_youtube'] ?? 'https://youtube.com' ?>">
                    </div>

                    <h5 class="text-white mt-4 mb-2"><i class="fa-solid fa-home text-info me-2"></i>Homepage Contents</h5>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Hero Subtitle</label>
                        <input type="text" name="hero_subtitle" class="form-control form-control-custom" value="<?= $settings['hero_subtitle'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Hero Title</label>
                        <input type="text" name="hero_title" class="form-control form-control-custom" value="<?= $settings['hero_title'] ?? '' ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">Hero Description Text</label>
                        <textarea name="hero_desc" rows="2" class="form-control form-control-custom" required><?= $settings['hero_desc'] ?? '' ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">About Title</label>
                        <input type="text" name="about_title" class="form-control form-control-custom" value="<?= $settings['about_title'] ?? '' ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-secondary">About Content Paragraphs</label>
                        <textarea name="about_content" rows="4" class="form-control form-control-custom" required><?= $settings['about_content'] ?? '' ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">About Point 1</label>
                        <input type="text" name="about_points_1" class="form-control form-control-custom" value="<?= $settings['about_points_1'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">About Point 2</label>
                        <input type="text" name="about_points_2" class="form-control form-control-custom" value="<?= $settings['about_points_2'] ?? '' ?>" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-4"><i class="fa-solid fa-floppy-disk me-2"></i>Save Configurations</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const adminSettingsForm = document.getElementById('adminSettingsForm');
    if (adminSettingsForm) {
        adminSettingsForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminSettingsForm);

            fetch('/api/admin/settings/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    SwalCustom.fire('Saved', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to save system settings.', 'error');
            });
        });
    }
});
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
