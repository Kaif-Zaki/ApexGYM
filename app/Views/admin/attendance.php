<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-clipboard-user text-warning me-2"></i>Attendance Management</h2>
        <p class="text-secondary">Track entries check-ins, manual check-outs, and log manual entries.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#manualAttendanceModal">
            <i class="fa-solid fa-plus me-2"></i>Log Manual Entry
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Complete Attendance Logs</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Date</th>
                    <th>Check In Time</th>
                    <th>Check Out Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">No check-in logs found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $l): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong class="text-white d-block"><?= $l['name'] ?></strong>
                                    <small class="text-secondary"><?= $l['email'] ?></small>
                                </div>
                            </td>
                            <td><strong><?= date('Y-m-d', strtotime($l['check_in'])) ?></strong></td>
                            <td><i class="fa-regular fa-clock text-info me-2"></i><?= date('h:i A', strtotime($l['check_in'])) ?></td>
                            <td>
                                <?php if ($l['check_out']): ?>
                                    <i class="fa-regular fa-clock text-warning me-2"></i><?= date('h:i A', strtotime($l['check_out'])) ?>
                                <?php else: ?>
                                    <span class="text-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($l['status'] === 'checked_in'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-1">Gym Floor</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-3 py-1">Checked Out</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Manual Check-in Modal -->
<div class="modal fade" id="manualAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Log Manual Attendance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="manualAttendanceForm">
                    <?= CSRF::input() ?>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Select Member</label>
                        <select name="user_id" class="form-select form-select-custom form-control-custom" required>
                            <option value="">Choose Member</option>
                            <?php foreach ($members as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['name'] ?> (<?= $m['email'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Check-in Time (YYYY-MM-DD HH:MM:SS)</label>
                        <input type="text" name="check_in" class="form-control form-control-custom" value="<?= date('Y-m-d H:i:s') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Check-out Time (Optional)</label>
                        <input type="text" name="check_out" class="form-control form-control-custom" placeholder="e.g. <?= date('Y-m-d H:i:s', strtotime('+1 hour')) ?>">
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-3">Log Record</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const attModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('manualAttendanceModal')) : null;

document.addEventListener('DOMContentLoaded', () => {
    const manualAttendanceForm = document.getElementById('manualAttendanceForm');
    if (manualAttendanceForm) {
        manualAttendanceForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(manualAttendanceForm);

            fetch('/api/admin/attendance/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (attModal) attModal.hide();
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Attendance logging failed.', 'error');
            });
        });
    }
});
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
