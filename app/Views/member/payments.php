<?php require_once APP_ROOT . '/Views/layout/member_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-receipt text-info me-2"></i>Payment History</h2>
        <p class="text-secondary">Track subscription transaction billing histories and download invoices.</p>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Billing Records</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Membership Plan</th>
                    <th>Paid Amount</th>
                    <th>Payment Method</th>
                    <th>Transaction ID</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">No billing invoice logs found. Subscribe to a plan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><strong><?= date('Y-m-d H:i', strtotime($p['payment_date'])) ?></strong></td>
                            <td><?= $p['plan_name'] ?: 'Custom Plan' ?></td>
                            <td><strong class="text-info">$<?= $p['amount'] ?></strong></td>
                            <td><?= $p['payment_method'] ?></td>
                            <td><code class="text-secondary"><?= $p['transaction_id'] ?></code></td>
                            <td>
                                <?php if ($p['status'] === 'success'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-1">Paid Success</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-1"><?= ucfirst($p['status']) ?></span>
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
