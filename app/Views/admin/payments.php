<?php require_once APP_ROOT . '/Views/layout/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-file-invoice-dollar text-warning me-2"></i>Payments Billing</h2>
        <p class="text-secondary">View billing invoices history logs and active cashflows.</p>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Billing Directory Logs</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Member Account</th>
                    <th>Plan Purchased</th>
                    <th>Amount Paid</th>
                    <th>Billing Method</th>
                    <th>Transaction ID</th>
                    <th>Purchase Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-3">No payments recorded.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td>
                                <div>
                                    <strong class="text-white d-block"><?= $p['member_name'] ?></strong>
                                    <small class="text-secondary"><?= $p['member_email'] ?></small>
                                </div>
                            </td>
                            <td><?= $p['plan_name'] ?: 'Custom Plan' ?></td>
                            <td><strong class="text-info">$<?= $p['amount'] ?></strong></td>
                            <td><?= $p['payment_method'] ?></td>
                            <td><code class="text-secondary"><?= $p['transaction_id'] ?></code></td>
                            <td><?= date('Y-m-d H:i', strtotime($p['payment_date'])) ?></td>
                            <td>
                                <?php if ($p['status'] === 'success'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Success</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><?= ucfirst($p['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
