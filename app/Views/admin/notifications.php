<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-bullhorn text-warning me-2"></i>Broadcast Notifications</h2>
        <p class="text-secondary">Send push alerts and system messages directly to specific gym members.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="card glass-panel p-5 border-0">
            <h5 class="text-white mb-4">Create Notification Alert</h5>
            
            <form id="adminBroadcastForm">
                <?= CSRF::input() ?>
                
                <div class="mb-3">
                    <label class="form-label text-secondary">Target Member Recipient</label>
                    <select name="user_id" class="form-select form-select-custom form-control-custom" required>
                        <option value="">Select Member</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= $m['name'] ?> (<?= $m['email'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-secondary">Alert Title</label>
                    <input type="text" name="title" class="form-control form-control-custom" placeholder="e.g. Schedule Update" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-secondary">Notification Message Content</label>
                    <textarea name="message" rows="4" class="form-control form-control-custom" placeholder="Type notification details..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-neon-blue w-100 py-3"><i class="fa-solid fa-paper-plane me-2"></i>Send Notification</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const adminBroadcastForm = document.getElementById('adminBroadcastForm');
    if (adminBroadcastForm) {
        adminBroadcastForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminBroadcastForm);

            fetch('/api/admin/notification/send', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    SwalCustom.fire('Sent!', data.message, 'success');
                    adminBroadcastForm.reset();
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Alert transmission failed.', 'error');
            });
        });
    }
});
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
