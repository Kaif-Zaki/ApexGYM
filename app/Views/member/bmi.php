<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-calculator text-info me-2"></i>BMI Tracking</h2>
        <p class="text-secondary">Regularly calculate and log your BMI (Body Mass Index) logs.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#logBmiModal">
            <i class="fa-solid fa-plus me-2"></i>Log New BMI Index
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">BMI Records History</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight</th>
                    <th>Height</th>
                    <th>Calculated BMI</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">No BMI tracking history found. Log weight metrics.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($history as $log): ?>
                        <?php
                        $status = 'Normal';
                        $color = '#00f0ff';
                        if ($log['bmi'] < 18.5) {
                            $status = 'Underweight';
                            $color = '#ffc107';
                        } elseif ($log['bmi'] >= 25 && $log['bmi'] < 29.9) {
                            $status = 'Overweight';
                            $color = '#ff6b00';
                        } elseif ($log['bmi'] >= 29.9) {
                            $status = 'Obese';
                            $color = '#dc3545';
                        }
                        ?>
                        <tr>
                            <td><strong><?= $log['recorded_at'] ?></strong></td>
                            <td><?= $log['weight'] ?> kg</td>
                            <td><?= $log['height'] ?> m</td>
                            <td><strong style="color: <?= $color ?>"><?= $log['bmi'] ?></strong></td>
                            <td><span class="badge border px-3 py-1" style="color: <?= $color ?>; border-color: <?= $color ?>; background: transparent;"><?= $status ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Log BMI Index Modal -->
<div class="modal fade" id="logBmiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Log Measurements</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="logBmiForm">
                    <?= CSRF::input() ?>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Weight (kg)</label>
                        <input type="number" step="0.1" name="weight" class="form-control form-control-custom" placeholder="e.g. 80.5" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Height (meters)</label>
                        <input type="number" step="0.01" name="height" class="form-control form-control-custom" placeholder="e.g. 1.80" required>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-3">Record Log Entry</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
