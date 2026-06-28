<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Membership Plans</span>
            <h2 class="section-title">CHOOSE YOUR SUBSCRIPTION</h2>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($plans as $p): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel h-100 p-4 border-0 text-center tilt-card">
                        <h4 class="text-white mb-2"><?= $p['name'] ?></h4>
                        <p class="text-secondary text-sm"><?= $p['description'] ?></p>
                        <h1 class="display-4 font-weight-bold text-info my-3">$<?= $p['price'] ?><span class="fs-6 text-secondary">/mo</span></h1>
                        <hr class="border-secondary mb-4">
                        <ul class="list-unstyled text-secondary text-sm text-start mb-4">
                            <?php foreach (explode(',', $p['features']) as $feat): ?>
                                <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i><?= trim($feat) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="/register" class="btn btn-neon-orange w-100 py-3 mt-auto"><i class="fa-solid fa-cart-shopping me-2"></i>Choose Plan</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
