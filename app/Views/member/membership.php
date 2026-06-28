<?php
require_once APP_ROOT . '/Views/layout/member_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-id-card text-info me-2"></i>Membership Settings</h2>
        <p class="text-secondary">Track subscription expiry dates or choose plan packages to upgrade access parameters.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Active Status Card -->
    <div class="col-lg-4">
        <div class="card glass-panel p-4 border-0 h-100 text-center">
            <h5 class="text-secondary uppercase mb-3">Active Subscription</h5>
            <h2 class="text-info mb-3"><?= $profile['plan_name'] ?: 'No Active Subscription' ?></h2>
            
            <?php if ($profile['plan_name']): ?>
                <h1 class="display-6 font-weight-bold text-white">$<?= $profile['plan_price'] ?><span class="fs-6 text-secondary">/mo</span></h1>
                <hr class="border-secondary my-3">
                <div class="text-start mb-4">
                    <p class="text-secondary mb-1">Status: 
                        <span class="badge bg-success bg-opacity-10 text-success border border-success"><?= ucfirst($profile['membership_status']) ?></span>
                    </p>
                    <p class="text-secondary mb-0">Expires On: <strong><?= $profile['membership_expiry'] ?></strong></p>
                </div>
            <?php else: ?>
                <p class="text-secondary">Unlock premium training grids by choosing a membership package.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upgrade / Buy Plans -->
    <div class="col-lg-8">
        <div class="card glass-panel p-4 border-0">
            <h4 class="text-white mb-4"><i class="fa-solid fa-cart-plus text-warning me-2"></i>Available Subscriptions</h4>
            
            <div class="row g-3">
                <?php foreach ($plans as $p): ?>
                    <div class="col-md-6">
                        <div class="p-3 border border-secondary rounded-3 bg-black bg-opacity-30 h-100 d-flex flex-column">
                            <h5 class="text-white mb-1"><?= $p['name'] ?></h5>
                            <h4 class="text-info my-2">$<?= $p['price'] ?> <span class="fs-6 text-secondary">/mo</span></h4>
                            <p class="text-secondary text-xs mb-3 flex-grow-1"><?= $bFeatures = implode(', ', array_slice(explode(',', $p['features']), 0, 3)) ?>...</p>
                            
                            <?php if ($profile['membership_plan_id'] == $p['id'] && $profile['membership_status'] === 'active'): ?>
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>Active Subscription</button>
                            <?php else: ?>
                                <button class="btn btn-neon-blue btn-sm w-100 buy-plan-btn" data-plan-id="<?= $p['id'] ?>" data-plan-name="<?= $p['name'] ?>" data-csrf="<?= CSRF::generate() ?>">Subscribe Now</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
