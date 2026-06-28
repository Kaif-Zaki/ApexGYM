<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-weight-scale text-info me-2"></i>Progress Tracking</h2>
        <p class="text-secondary">Track measurements (chest, waist, hips, biceps, thighs) to analyze body transformations.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#logProgressModal">
            <i class="fa-solid fa-plus me-2"></i>Log Dimensions Entry
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Body Measurements History</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight</th>
                    <th>Chest</th>
                    <th>Waist</th>
                    <th>Hips</th>
                    <th>Biceps</th>
                    <th>Thighs</th>
                    <th>Photo Path</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-3">No measurement entries found. Log metrics.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($history as $log): ?>
                        <tr>
                            <td><strong><?= $log['recorded_at'] ?></strong></td>
                            <td><?= $log['weight'] ?> kg</td>
                            <td><?= $log['chest'] ? $log['chest'] . ' cm' : '-' ?></td>
                            <td><?= $log['waist'] ? $log['waist'] . ' cm' : '-' ?></td>
                            <td><?= $log['hips'] ? $log['hips'] . ' cm' : '-' ?></td>
                            <td><?= $log['biceps'] ? $log['biceps'] . ' cm' : '-' ?></td>
                            <td><?= $log['thighs'] ? $log['thighs'] . ' cm' : '-' ?></td>
                            <td>
                                <?php if ($log['photo_path']): ?>
                                    <a href="<?= $log['photo_path'] ?>" target="_blank" class="text-info"><i class="fa-solid fa-image me-1"></i>View Photo</a>
                                <?php else: ?>
                                    <span class="text-secondary">No Photo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Log Measurements Modal -->
<div class="modal fade" id="logProgressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Log Measurements Dimensions</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="logProgressForm" enctype="multipart/form-data">
                    <?= CSRF::input() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Current Weight (kg)</label>
                            <input type="number" step="0.1" name="weight" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Chest (cm)</label>
                            <input type="number" step="0.1" name="chest" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Waist (cm)</label>
                            <input type="number" step="0.1" name="waist" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Hips (cm)</label>
                            <input type="number" step="0.1" name="hips" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Biceps (cm)</label>
                            <input type="number" step="0.1" name="biceps" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Thighs (cm)</label>
                            <input type="number" step="0.1" name="thighs" class="form-control form-control-custom">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary">Upload Progress Photo (Optional)</label>
                            <input type="file" name="photo" accept="image/*" class="form-control form-control-custom">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-4">Record Progress Log</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
