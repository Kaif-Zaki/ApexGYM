<?php
require_once APP_ROOT . '/Views/layout/header.php';
use App\Core\CSRF;
?>

<section class="py-5 d-flex align-items-center" style="min-height: 100vh; margin-top: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6" data-aos="zoom-in">
                
                <!-- Display session errors -->
                <?php if ($flash = get_flash('error')): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger text-sm mb-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $flash['message'] ?>
                    </div>
                <?php endif; ?>

                <div class="card glass-panel p-5 border-0 text-center">
                    <h3 class="text-white mb-2">Create Account</h3>
                    <p class="text-secondary text-sm mb-4">Join Apex Gym & Fitness and start tracking workouts.</p>
                    
                    <form action="/register" method="POST" class="text-start">
                        <?= CSRF::input() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Full Name</label>
                                <input type="text" name="name" class="form-control form-control-custom" placeholder="e.g. Alex Rivers" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-custom" placeholder="e.g. alex@gmail.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Phone Number</label>
                                <input type="tel" name="phone" class="form-control form-control-custom" placeholder="e.g. +1 555-0000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Choose Initial Plan</label>
                                <select name="membership_plan_id" class="form-select form-select-custom form-control-custom">
                                    <option value="">Select Plan (Optional)</option>
                                    <?php foreach ($plans as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= $p['name'] ?> ($<?= $p['price'] ?>/mo)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary">Password</label>
                                <input type="password" name="password" class="form-control form-control-custom" placeholder="•••••••• (Min 6 characters)" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-neon-orange w-100 py-3 mt-4 mb-3">Sign Up</button>
                    </form>
                    
                    <small class="text-secondary">Already have an account? <a href="/login" class="text-info text-decoration-none">Sign In</a></small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
