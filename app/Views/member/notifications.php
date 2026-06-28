<?php require_once APP_ROOT . '/Views/layout/member_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-bell text-info me-2"></i>My Notifications</h2>
        <p class="text-secondary">Track admin updates, diet charts assignments, and account credentials modifications.</p>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Inbox Alerts</h4>
    
    <div class="list-group list-group-flush">
        <?php if (empty($notifications)): ?>
            <div class="text-center text-secondary py-4">No notifications found in your inbox.</div>
        <?php else: ?>
            <?php foreach ($notifications as $n): ?>
                <div class="list-group-item bg-transparent text-white border-bottom border-secondary py-3 px-0">
                    <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                        <h5 class="mb-1 text-info"><?= $n['title'] ?></h5>
                        <small class="text-secondary"><?= date('M d, Y h:i A', strtotime($n['created_at'])) ?></small>
                    </div>
                    <p class="mb-0 text-secondary text-sm"><?= $n['message'] ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
