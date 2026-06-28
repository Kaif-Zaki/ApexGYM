<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Reviews</span>
            <h2 class="section-title">WHAT OUR CLIENTS EXPERIENCE</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
                <div class="col-md-6" data-aos="fade-up">
                    <div class="card glass-panel p-4 h-100 border-0 tilt-card">
                        <div class="text-warning mb-3">
                            <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-secondary italic mb-4">"<?= $t['content'] ?>"</p>
                        <div class="d-flex align-items-center mt-auto">
                            <img src="<?= $t['avatar'] ?>" alt="<?= $t['name'] ?>" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <div>
                                <h6 class="text-white mb-0"><?= $t['name'] ?></h6>
                                <small class="text-info"><?= $t['role'] ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
