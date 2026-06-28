<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-calendar-check text-info me-2"></i>Attendance Tracking</h2>
        <p class="text-secondary">Track your entries, workout days volume, and check-in history logs.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <?php if (!$today_attendance): ?>
            <button class="btn btn-neon-blue w-100 py-3" id="memberCheckInBtn" data-csrf="<?= CSRF::generate() ?>">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Check In Now
            </button>
        <?php elseif ($today_attendance['status'] === 'checked_in'): ?>
            <button class="btn btn-neon-orange w-100 py-3" id="memberCheckOutBtn" data-csrf="<?= CSRF::generate() ?>">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Check Out Now
            </button>
        <?php else: ?>
            <button class="btn btn-outline-secondary w-100 py-3" disabled>Checked Out Today</button>
        <?php endif; ?>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Check-in Logs</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check In Time</th>
                    <th>Check Out Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-3">No check-in logs found. Run check-in widget.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($history as $log): ?>
                        <tr>
                            <td><strong><?= date('Y-m-d', strtotime($log['check_in'])) ?></strong></td>
                            <td><i class="fa-regular fa-clock text-info me-2"></i><?= date('h:i A', strtotime($log['check_in'])) ?></td>
                            <td>
                                <?php if ($log['check_out']): ?>
                                    <i class="fa-regular fa-clock text-warning me-2"></i><?= date('h:i A', strtotime($log['check_out'])) ?>
                                <?php else: ?>
                                    <span class="text-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($log['status'] === 'checked_in'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-1">Inside Gym</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-3 py-1">Completed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
