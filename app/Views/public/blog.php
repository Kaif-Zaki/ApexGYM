<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Articles</span>
            <h2 class="section-title">FITNESS & HEALTH BLOG</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($blogs as $b): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel h-100 border-0 p-0 overflow-hidden tilt-card">
                        <?php if ($b['image_url']): ?>
                            <img src="<?= $b['image_url'] ?>" alt="<?= $b['title'] ?>" class="w-100" style="height: 220px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="p-4">
                            <small class="text-info"><?= date('F d, Y', strtotime($b['created_at'])) ?></small>
                            <h4 class="text-white my-2"><?= $b['title'] ?></h4>
                            <p class="text-secondary text-sm mb-4"><?= substr(strip_tags($b['content']), 0, 120) ?>...</p>
                            <a href="/blog/<?= $b['slug'] ?>" class="btn btn-outline-info btn-sm">Read Article</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
