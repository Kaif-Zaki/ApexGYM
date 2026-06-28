<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Our Team</span>
            <h2 class="section-title">MEET PROFESSIONAL COACHES</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($trainers as $t): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel h-100 border-0 p-4 text-center tilt-card">
                        <img src="<?= $t['avatar'] ?>" alt="<?= $t['name'] ?>" class="img-fluid rounded-circle mb-3 border border-info mx-auto" style="width: 140px; height: 140px; object-fit: cover;">
                        <h4 class="text-white mb-1"><?= $t['name'] ?></h4>
                        <span class="text-info uppercase mb-3 d-block" style="font-size:0.9rem; font-weight:600"><?= $t['specialization'] ?></span>
                        <p class="text-secondary text-sm mb-3"><?= $t['bio'] ?></p>
                        <div class="p-2 border border-secondary rounded bg-dark bg-opacity-50 text-secondary text-sm mb-3">
                            <i class="fa-solid fa-briefcase text-info me-2"></i>Experience: <strong><?= $t['experience'] ?></strong>
                        </div>
                        <div class="d-flex justify-content-center text-warning gap-1">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <span class="text-white ms-1"><?= $t['rating'] ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
