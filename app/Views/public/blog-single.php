<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <a href="/blog" class="btn btn-outline-secondary btn-sm mb-4"><i class="fa-solid fa-arrow-left me-2"></i>Back to Blog</a>
        
        <div class="card glass-panel p-5 border-0" data-aos="fade-up">
            <small class="text-info"><?= date('F d, Y', strtotime($blog['created_at'])) ?></small>
            <h1 class="text-white my-3 display-5 font-weight-bold"><?= $blog['title'] ?></h1>
            
            <?php if ($blog['image_url']): ?>
                <img src="<?= $blog['image_url'] ?>" alt="<?= $blog['title'] ?>" class="img-fluid rounded-4 my-4 border border-secondary shadow-lg w-100" style="max-height: 450px; object-fit: cover;">
            <?php endif; ?>
            
            <div class="text-secondary fs-5 mt-3" style="line-height:1.8">
                <?= nl2br($blog['content']) ?>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
