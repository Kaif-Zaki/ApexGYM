<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Programs</span>
            <h2 class="section-title">ACTIVE FITNESS CLASSES</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($programs as $p): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel h-100 border-0 p-0 overflow-hidden tilt-card">
                        <img src="<?= $p['image_url'] ?>" alt="<?= $p['name'] ?>" class="w-100" style="height: 200px; object-fit: cover;">
                        <div class="p-4">
                            <h4 class="text-white mb-2"><?= $p['name'] ?></h4>
                            <p class="text-secondary text-sm mb-4"><?= $p['description'] ?></p>
                            <div class="d-flex align-items-center border-top border-secondary pt-3 mt-3">
                                <img src="<?= $p['trainer_avatar'] ?>" alt="<?= $p['trainer_name'] ?>" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                <div>
                                    <small class="text-secondary d-block">Coached by</small>
                                    <strong class="text-white"><?= $p['trainer_name'] ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
