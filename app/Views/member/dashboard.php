<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<!-- Dashboard Top Header Row -->
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-chart-line text-info me-2"></i>Welcome, <?= $profile['name'] ?>!</h2>
        <p class="text-secondary mb-0">Here is your daily tracking summary and fitness plan overview.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <!-- Today Attendance Checkin Widget -->
        <?php if (!$today_attendance): ?>
            <button class="btn btn-neon-blue py-3 px-4 w-100" id="memberCheckInBtn" data-csrf="<?= CSRF::generate() ?>">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Check In Today
            </button>
        <?php elseif ($today_attendance['status'] === 'checked_in'): ?>
            <button class="btn btn-neon-orange py-3 px-4 w-100" id="memberCheckOutBtn" data-csrf="<?= CSRF::generate() ?>">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Check Out Today
            </button>
        <?php else: ?>
            <button class="btn btn-outline-secondary py-3 px-4 w-100" disabled>
                <i class="fa-solid fa-circle-check me-2 text-success"></i>Checked Out
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Analytics Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <small class="text-secondary uppercase tracking-wider text-xs">Membership Status</small>
            <h3 class="text-white mt-2 mb-1">
                <?php if ($profile['membership_status'] === 'active'): ?>
                    <span class="text-success"><i class="fa-solid fa-circle-check me-2"></i>Active</span>
                <?php else: ?>
                    <span class="text-warning"><i class="fa-solid fa-circle-exclamation me-2"></i><?= ucfirst($profile['membership_status'] ?? 'None') ?></span>
                <?php endif; ?>
            </h3>
            <span class="text-secondary text-xs"><?= $profile['plan_name'] ?? 'No Plan Selected' ?></span>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <small class="text-secondary uppercase tracking-wider text-xs">Latest BMI Index</small>
            <h3 class="text-info mt-2 mb-1"><i class="fa-solid fa-gauge me-2"></i><?= $latest_bmi['bmi'] ?? 'N/A' ?></h3>
            <span class="text-secondary text-xs">Recorded: <?= $latest_bmi['recorded_at'] ?? 'No logs' ?></span>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <small class="text-secondary uppercase tracking-wider text-xs">Current Weight</small>
            <h3 class="text-warning mt-2 mb-1"><i class="fa-solid fa-weight-scale me-2"></i><?= $latest_progress['weight'] ?? ($latest_bmi['weight'] ?? 'N/A') ?> kg</h3>
            <span class="text-secondary text-xs">Goal Weight: N/A</span>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <small class="text-secondary uppercase tracking-wider text-xs">Unread Alerts</small>
            <h3 class="text-white mt-2 mb-1"><i class="fa-solid fa-bell text-warning me-2"></i><?= $unread_notifications_count ?></h3>
            <a href="/dashboard/notifications" class="text-info text-decoration-none text-xs">Open Notification Center</a>
        </div>
    </div>
</div>

<!-- Graph + Profile Overview Layout Grid -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card glass-panel p-4 border-0 mb-4">
            <h4 class="text-white mb-4"><i class="fa-solid fa-chart-line text-info me-2"></i>BMI Index Tracking History</h4>
            <div style="position: relative; height: 320px;">
                <canvas id="bmiHistoryChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card glass-panel p-4 border-0 text-center">
            <img src="<?= $profile['avatar'] ?>" alt="<?= $profile['name'] ?>" class="rounded-circle border border-info mx-auto mb-3" style="width:110px; height:110px; object-fit: cover;">
            <h4 class="text-white mb-1"><?= $profile['name'] ?></h4>
            <small class="text-secondary mb-3 d-block"><?= $profile['email'] ?></small>
            
            <div class="text-start p-3 border border-secondary rounded bg-dark bg-opacity-40">
                <span class="text-info d-block text-xs uppercase tracking-wider font-weight-bold mb-1">Active Goal</span>
                <p class="text-white mb-0 text-sm italic">"<?= $profile['fitness_goal'] ?: 'No goal set yet.' ?>"</p>
            </div>
            
            <a href="/dashboard/profile" class="btn btn-outline-info w-100 btn-sm mt-4"><i class="fa-solid fa-user-pen me-2"></i>Edit Profile Settings</a>
        </div>
    </div>
</div>

<!-- Setup ChartJS for BMI Logs -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('bmiHistoryChart');
    if (ctx) {
        // We will fetch mock dates if history is empty, otherwise load database values
        let labels = [];
        let dataValues = [];

        <?php
        // Prepare list of past BMI logs for ChartJS in reverse order (oldest to newest)
        $bmiHistoryModel = new App\Models\BmiTrack();
        $logs = array_reverse(array_slice($bmiHistoryModel->getBmiHistory(Session::getUserId()), 0, 8));
        foreach ($logs as $l) {
            echo "labels.push('" . $l['recorded_at'] . "');";
            echo "dataValues.push(" . $l['bmi'] . ");";
        }
        ?>

        if (labels.length === 0) {
            labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
            dataValues = [25.5, 25.1, 24.8, 24.6];
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'BMI Index Value',
                    data: dataValues,
                    borderColor: '#00f0ff',
                    backgroundColor: 'rgba(0, 240, 255, 0.1)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#ff6b00',
                    pointBorderColor: '#fff',
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: '#a0aec0', font: { family: 'Outfit' } }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#a0aec0' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    y: {
                        ticks: { color: '#a0aec0' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    }
});
</script>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
