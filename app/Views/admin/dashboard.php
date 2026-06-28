<?php require_once APP_ROOT . '/Views/layout/admin_header.php'; ?>

<!-- Admin Dashboard Overview Heading -->
<div class="row align-items-center mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-chart-pie text-warning me-2"></i>Analytics Dashboard</h2>
        <p class="text-secondary">Summary metrics compilation of member registrations, trainer profiles, billing records, and logs.</p>
    </div>
</div>

<!-- Core Stats Counters -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-secondary uppercase text-xs">Total Members</small>
                    <h2 class="text-white mt-1 mb-0 font-weight-bold"><?= $member_count ?></h2>
                </div>
                <div class="fs-1 text-info"><i class="fa-solid fa-users"></i></div>
            </div>
            <a href="/admin/members" class="text-info text-xs mt-3 text-decoration-none">Manage Members <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-secondary uppercase text-xs">Gym Coaches</small>
                    <h2 class="text-white mt-1 mb-0 font-weight-bold"><?= $trainer_count ?></h2>
                </div>
                <div class="fs-1 text-warning"><i class="fa-solid fa-user-tie"></i></div>
            </div>
            <a href="/admin/trainers" class="text-warning text-xs mt-3 text-decoration-none">Manage Trainers <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-secondary uppercase text-xs">Total Earnings</small>
                    <h2 class="text-white mt-1 mb-0 font-weight-bold">$<?= number_format($total_earnings, 2) ?></h2>
                </div>
                <div class="fs-1 text-success"><i class="fa-solid fa-wallet"></i></div>
            </div>
            <a href="/admin/payments" class="text-success text-xs mt-3 text-decoration-none">View Billings <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card glass-panel p-4 border-0">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-secondary uppercase text-xs">Unread Queries</small>
                    <h2 class="text-white mt-1 mb-0 font-weight-bold"><?= $unread_messages ?></h2>
                </div>
                <div class="fs-1 text-danger"><i class="fa-solid fa-envelope"></i></div>
            </div>
            <a href="/admin/messages" class="text-danger text-xs mt-3 text-decoration-none">Open Inbox <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>

<!-- Income Chart Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card glass-panel p-4 border-0">
            <h4 class="text-white mb-4"><i class="fa-solid fa-chart-column text-info me-2"></i>Monthly Income Aggregate Analytics</h4>
            <div style="position: relative; height: 300px;">
                <canvas id="earningsAnalyticsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Invoices & Checks Row -->
<div class="row g-4">
    <!-- Recent Invoices -->
    <div class="col-lg-6">
        <div class="card glass-panel p-4 border-0 h-100">
            <h5 class="text-white mb-3"><i class="fa-solid fa-receipt text-warning me-2"></i>Recent Payments</h5>
            <div class="table-responsive">
                <table class="table table-custom text-sm">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Paid Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_payments)): ?>
                            <tr>
                                <td colspan="4" class="text-secondary text-center py-3">No payments recorded.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_payments as $rp): ?>
                                <tr>
                                    <td><?= $rp['member_name'] ?></td>
                                    <td><?= $rp['plan_name'] ?></td>
                                    <td><strong class="text-info">$<?= $rp['amount'] ?></strong></td>
                                    <td class="text-secondary"><?= date('Y-m-d', strtotime($rp['payment_date'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Checks -->
    <div class="col-lg-6">
        <div class="card glass-panel p-4 border-0 h-100">
            <h5 class="text-white mb-3"><i class="fa-solid fa-clipboard-user text-info me-2"></i>Recent Attendance Check-Ins</h5>
            <div class="table-responsive">
                <table class="table table-custom text-sm">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Check-in Time</th>
                            <th>Check-out Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_attendance)): ?>
                            <tr>
                                <td colspan="4" class="text-secondary text-center py-3">No active check-ins logs today.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_attendance as $ra): ?>
                                <tr>
                                    <td><?= $ra['name'] ?></td>
                                    <td><?= date('H:i A', strtotime($ra['check_in'])) ?></td>
                                    <td><?= $ra['check_out'] ? date('H:i A', strtotime($ra['check_out'])) : '-' ?></td>
                                    <td>
                                        <?php if ($ra['status'] === 'checked_in'): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info">Gym Floor</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Left</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Setup Earnings aggregate line/bar chart -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('earningsAnalyticsChart');
    if (ctx) {
        let labels = [];
        let dataValues = [];

        <?php
        foreach ($monthly_earnings as $me) {
            echo "labels.push('" . $me['month'] . "');";
            echo "dataValues.push(" . $me['earnings'] . ");";
        }
        ?>

        if (labels.length === 0) {
            labels = ['January', 'February', 'March', 'April', 'May', 'June'];
            dataValues = [1200, 1900, 3000, 5000, 4000, 6000];
        }

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Earnings ($)',
                    data: dataValues,
                    backgroundColor: 'rgba(0, 240, 255, 0.45)',
                    borderColor: '#00f0ff',
                    borderWidth: 1.5,
                    borderRadius: 8,
                    hoverBackgroundColor: '#ff6b00'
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
