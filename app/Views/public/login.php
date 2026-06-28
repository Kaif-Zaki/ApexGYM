<?php
require_once APP_ROOT . '/Views/layout/header.php';
use App\Core\CSRF;
?>

<section class="py-5 d-flex align-items-center" style="min-height: 100vh; margin-top: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5" data-aos="zoom-in">
                
                <!-- Display session errors -->
                <?php if ($flash = get_flash('error')): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger text-sm mb-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $flash['message'] ?>
                    </div>
                <?php endif; ?>
                <?php if ($flash = get_flash('success')): ?>
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success text-sm mb-3">
                        <i class="fa-solid fa-circle-check me-2"></i><?= $flash['message'] ?>
                    </div>
                <?php endif; ?>

                <div class="card glass-panel p-5 border-0 text-center">
                    <h3 class="text-white mb-2">Welcome Back</h3>
                    <p class="text-secondary text-sm mb-4">Enter credentials to enter your member portal.</p>
                    
                    <form action="/login" method="POST" class="text-start">
                        <?= CSRF::input() ?>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-custom" placeholder="member@gym.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary">Password</label>
                            <input type="password" name="password" class="form-control form-control-custom" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-neon-blue w-100 py-3 mb-3">Sign In</button>
                    </form>
                    
                    <small class="text-secondary">Don't have an account? <a href="/register" class="text-warning text-decoration-none">Sign Up</a></small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
