<?php require_once APP_ROOT . '/Views/layout/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-file-contract text-warning me-2"></i>System Reports & Analytics</h2>
        <p class="text-secondary">Track subscription preferences breakdown and weekly attendance volume distribution.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Plan Popularity Chart -->
    <div class="col-lg-6">
        <div class="card glass-panel p-4 border-0">
            <h5 class="text-white mb-4">Plan Popularity Breakdown</h5>
            <div style="position: relative; height: 280px;">
                <canvas id="planPopularityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Attendance Day Distribution Chart -->
    <div class="col-lg-6">
        <div class="card glass-panel p-4 border-0">
            <h5 class="text-white mb-4">Weekly Attendance Volume</h5>
            <div style="position: relative; height: 280px;">
                <canvas id="attendanceVolumeChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Setup ChartJS configurations -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Plan Popularity
    const ctx1 = document.getElementById('planPopularityChart');
    if (ctx1) {
        let labels = [];
        let dataValues = [];

        <?php
        foreach ($plans_popularity as $pp) {
            echo "labels.push('" . $pp['name'] . "');";
            echo "dataValues.push(" . $pp['registrations'] . ");";
        }
        ?>

        new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: ['#00f0ff', '#ff6b00', '#20c997', '#ffc107', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#a0aec0', font: { family: 'Outfit' } }
                    }
                }
            }
        });
    }

    // 2. Attendance Volume by day
    const ctx2 = document.getElementById('attendanceVolumeChart');
    if (ctx2) {
        let labels = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        let dataValues = [0, 0, 0, 0, 0, 0, 0];

        <?php
        foreach ($attendance_by_day as $ad) {
            $w = intval($ad['weekday']);
            echo "dataValues[" . $w . "] = " . $ad['logs'] . ";";
        }
        ?>

        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Entries Count',
                    data: dataValues,
                    borderColor: '#ff6b00',
                    backgroundColor: 'rgba(255, 107, 0, 0.1)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true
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

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
