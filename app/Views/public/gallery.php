<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Showcase</span>
            <h2 class="section-title">FACILITIES & TRAINING ZONES</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($gallery as $item): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel border-0 p-0 overflow-hidden position-relative group-gallery h-100">
                        <a href="<?= $item['image_url'] ?>" class="glightbox" data-gallery="gym-gallery" data-title="<?= $item['title'] ?>" data-description="Category: <?= $item['category'] ?>">
                            <img src="<?= $item['image_url'] ?>" alt="<?= $item['title'] ?>" class="w-100 hover-zoom" style="height: 250px; object-fit: cover; transition: transform 0.5s ease;">
                            <div class="p-3 bg-dark bg-opacity-75 border-top border-secondary">
                                <h5 class="text-white mb-1"><?= $item['title'] ?></h5>
                                <span class="badge bg-secondary"><?= $item['category'] ?></span>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.hover-zoom:hover {
    transform: scale(1.06);
}
</style>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
