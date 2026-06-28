<?php
require_once APP_ROOT . '/Views/layout/header.php';
use App\Core\CSRF;
?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Connect</span>
            <h2 class="section-title">GET IN TOUCH</h2>
        </div>

        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="card glass-panel p-4 border-0 h-100 tilt-card">
                    <h4 class="text-white mb-4">Contact Information</h4>
                    <p class="text-secondary"><i class="fa-solid fa-location-dot text-info me-3"></i><?= htmlspecialchars($settings['gym_address'] ?? '101 Fitness Boulevard, Suite 500, Neon City') ?></p>
                    <p class="text-secondary"><i class="fa-solid fa-phone text-info me-3"></i><?= htmlspecialchars($settings['gym_phone'] ?? '+1 (555) 123-4567') ?></p>
                    <p class="text-secondary"><i class="fa-solid fa-envelope text-info me-3"></i><?= htmlspecialchars($settings['gym_email'] ?? 'contact@apexgym.com') ?></p>
                    <hr class="border-secondary my-4">
                    <h5 class="text-white mb-3">Hours of Operation</h5>
                    <p class="text-secondary mb-1">Elite Subscriptions: <strong>24/7 Access</strong></p>
                    <p class="text-secondary">Standard Hours: <strong>6:00 AM - 10:00 PM</strong></p>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="card glass-panel p-4 border-0">
                    <form id="contactForm">
                        <?= CSRF::input() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Your Name</label>
                                <input type="text" name="name" class="form-control form-control-custom" placeholder="e.g. Marcus" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-custom" placeholder="e.g. marcus@gmail.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary">Subject</label>
                                <input type="text" name="subject" class="form-control form-control-custom" placeholder="Inquiry category" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-secondary">Message</label>
                                <textarea name="message" rows="5" class="form-control form-control-custom" placeholder="Type your message details..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-neon-blue py-3 px-5"><i class="fa-solid fa-paper-plane me-2"></i>Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
