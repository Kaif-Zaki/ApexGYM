<?php
require_once APP_ROOT . '/Views/layout/header.php';
use App\Core\CSRF;
?>

<!-- 1. Hero Section -->
<section class="hero-wrapper" id="home">
    <!-- Vanta canvas target element -->
    <div class="hero-vanta-container" id="vanta-canvas"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content" data-aos="zoom-out" data-aos-duration="1200">
        <span class="section-subtitle"><?= htmlspecialchars($settings['hero_subtitle'] ?? '2026 NEXT-GEN FITNESS') ?></span>
        <h1 class="hero-title"><?= $settings['hero_title'] ?? 'SHAPE YOUR BODY<br>CRAFT YOUR <span>LEGACY</span>' ?></h1>
        <p class="text-secondary fs-5 mb-4 mx-auto style-desc" style="max-width: 650px;">
            <?= htmlspecialchars($settings['hero_desc'] ?? 'Experience glassmorphism aesthetic combined with elite training guides, dynamic metrics logging, and professional coaching staff.') ?>
        </p>
        <div class="hero-actions d-flex flex-wrap justify-content-center gap-3">
            <a href="/register" class="btn btn-neon-orange btn-lg"><i class="fa-solid fa-play me-2"></i>Start Free Trial</a>
            <a href="#plans" class="btn btn-neon-blue btn-lg"><i class="fa-solid fa-tags me-2"></i>View Plans</a>
        </div>
    </div>
</section>

<!-- 2. PureCounter Statistics Section -->
<section class="py-5 bg-black border-bottom border-secondary stats-container">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 stats-item">
                <h1 class="display-4 font-weight-bold text-info"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="1200">0</span>+</h1>
                <p class="text-secondary text-sm uppercase tracking-widest">Active Members</p>
            </div>
            <div class="col-md-3 stats-item">
                <h1 class="display-4 font-weight-bold text-warning"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="15">0</span>+</h1>
                <p class="text-secondary text-sm uppercase tracking-widest">Professional Coaches</p>
            </div>
            <div class="col-md-3 stats-item">
                <h1 class="display-4 font-weight-bold text-info"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="35">0</span>+</h1>
                <p class="text-secondary text-sm uppercase tracking-widest">Modern Equipment</p>
            </div>
            <div class="col-md-3 stats-item">
                <h1 class="display-4 font-weight-bold text-warning"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="99.4" data-purecounter-decimals="1">0</span>%</h1>
                <p class="text-secondary text-sm uppercase tracking-widest">Satisfaction rate</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. About Section -->
<section id="about" class="py-5 bg-parallax-about">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Our Story</span>
            <h2 class="section-title"><?= htmlspecialchars($settings['about_title'] ?? 'ABOUT APEX FITNESS') ?></h2>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=800&auto=format&fit=crop" alt="Gym Facilities" class="img-fluid rounded-4 border border-secondary shadow-lg">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h3 class="text-white mb-3">PUSH YOUR LIMITS</h3>
                <?php if (!empty($settings['about_content'])): ?>
                    <?php foreach (explode("\n\n", $settings['about_content']) as $para): ?>
                        <?php if (trim($para)): ?>
                            <p class="text-secondary mb-4"><?= nl2br(trim($para)) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-secondary mb-4">
                        Founded in 2026, Apex Gym was created to revolutionize the modern fitness workspace. We focus on providing high-impact training environments that merge aesthetic dark-neon layouts with premium weightlifting setups.
                    </p>
                    <p class="text-secondary mb-4">
                        Whether you are an elite powerlifter aiming to break records, or a beginner looking to improve health and BMI index tracking, our trainers provide the optimal path forward.
                    </p>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 border border-secondary rounded-3 bg-black bg-opacity-30">
                            <h5 class="text-info"><i class="fa-solid fa-square-check me-2"></i>Premium Equipment</h5>
                            <small class="text-secondary"><?= htmlspecialchars($settings['about_points_1'] ?? 'Hammer Strength & Eleiko plate racks.') ?></small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border border-secondary rounded-3 bg-black bg-opacity-30">
                            <h5 class="text-warning"><i class="fa-solid fa-square-check me-2"></i>Expert Coaching</h5>
                            <small class="text-secondary"><?= htmlspecialchars($settings['about_points_2'] ?? 'One-on-one custom workout & diet programs.') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Fitness Programs Section -->
<section id="programs" class="py-5" style="background: var(--dark-bg);">
    <div class="container py-5">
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

<!-- 5. Class Schedule Section -->
<section id="schedule" class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Timings</span>
            <h2 class="section-title">WEEKLY CLASS SCHEDULE</h2>
        </div>

        <div class="table-responsive" data-aos="fade-up">
            <table class="table table-custom table-hover border border-secondary rounded-3 overflow-hidden">
                <thead>
                    <tr>
                        <th>Class Name</th>
                        <th>Day of Week</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Coach</th>
                        <th>Capacity Limit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No scheduled classes at the moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $s): ?>
                            <tr>
                                <td>
                                    <strong class="text-white"><?= $s['program_name'] ?></strong>
                                </td>
                                <td><span class="badge bg-secondary px-3 py-2 text-white"><?= $s['day_of_week'] ?></span></td>
                                <td><i class="fa-regular fa-clock text-info me-2"></i><?= $s['start_time'] ?></td>
                                <td><i class="fa-regular fa-clock text-warning me-2"></i><?= $s['end_time'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $s['trainer_avatar'] ?>" alt="<?= $s['trainer_name'] ?>" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                        <span><?= $s['trainer_name'] ?></span>
                                    </div>
                                </td>
                                <td><i class="fa-solid fa-users text-secondary me-2"></i><?= $s['capacity'] ?> Max</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- 6. Membership Plans Section -->
<section id="plans" class="py-5" style="background: var(--dark-bg);">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Membership Packages</span>
            <h2 class="section-title">INVEST IN YOUR HEALTH</h2>
        </div>

        <div class="swiper plans-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($plans as $p): ?>
                    <div class="swiper-slide p-3">
                        <div class="card glass-panel p-4 text-center border-0 tilt-card h-100">
                            <h4 class="text-white mb-2"><?= $p['name'] ?></h4>
                            <p class="text-secondary text-xs"><?= $p['description'] ?></p>
                            <h1 class="display-5 font-weight-bold text-info my-3">$<?= $p['price'] ?><span class="fs-6 text-secondary">/mo</span></h1>
                            <ul class="list-unstyled text-secondary text-sm mb-4 text-start">
                                <?php foreach (explode(',', $p['features']) as $feat): ?>
                                    <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i><?= trim($feat) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="/register" class="btn btn-neon-orange w-100 mt-auto">Subscribe</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<!-- 7. Trainers Section -->
<section id="trainers" class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Elite Coaches</span>
            <h2 class="section-title">MEET OUR PROFESSIONAL TEAM</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($trainers as $t): ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up">
                    <div class="card glass-panel h-100 border-0 p-3 text-center tilt-card">
                        <img src="<?= $t['avatar'] ?>" alt="<?= $t['name'] ?>" class="img-fluid rounded-circle mb-3 border border-info mx-auto" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5 class="text-white mb-1"><?= $t['name'] ?></h5>
                        <small class="text-info uppercase mb-2 d-block"><?= $t['specialization'] ?></small>
                        <p class="text-secondary text-sm mb-3" style="font-size: 0.85rem;"><?= $t['bio'] ?></p>
                        <div class="d-flex justify-content-center text-warning gap-1">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <span class="text-white ms-1" style="font-size:0.85rem"><?= $t['rating'] ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. Gallery Section -->
<section id="gallery" class="py-5" style="background: var(--dark-bg);">
    <div class="container py-5">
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

<!-- 9. Testimonials Section -->
<section id="testimonials" class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title">WHAT OUR MEMBERS SAY</h2>
        </div>

        <div class="swiper testimonials-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($testimonials as $t): ?>
                    <div class="swiper-slide p-3">
                        <div class="card glass-panel p-4 border-0 h-100">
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
            <div class="swiper-pagination-testimonials text-center mt-3"></div>
        </div>
    </div>
</section>

<!-- 10. BMI Calculator Section -->
<section id="bmi" class="py-5 bg-parallax-bmi">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Fitness Tools</span>
            <h2 class="section-title">BMI CALCULATOR</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="card glass-panel p-5 border-0">
                    <form id="bmiForm">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Unit System</label>
                                <select class="form-select form-select-custom form-control-custom" name="unit" id="unitSelector">
                                    <option value="metric">Metric (kg / cm)</option>
                                    <option value="imperial">Imperial (lbs / inches)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary" id="weightLabel">Weight (kg)</label>
                                <input type="number" step="0.1" name="weight" class="form-control form-control-custom" placeholder="e.g. 75" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary" id="heightLabel">Height (cm)</label>
                                <input type="number" step="0.1" name="height" class="form-control form-control-custom" placeholder="e.g. 178" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-neon-blue w-100 py-3"><i class="fa-solid fa-calculator me-2"></i>Calculate BMI</button>
                            </div>
                        </div>
                    </form>

                    <!-- AJAX Output Container -->
                    <div id="bmiResultContainer"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. Nutrition Section -->
<section id="nutrition" class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Nutrition</span>
            <h2 class="section-title">DIETARY GUIDELINES & MACRONUTRIENTS</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card glass-panel p-4 border-0 h-100 tilt-card">
                    <h3 class="text-info mb-4"><i class="fa-solid fa-apple-whole me-2"></i>THE BULKING PROTOCOL</h3>
                    <p class="text-secondary">Designed for members aiming to maximize hypertrophy and strength indices. Focuses on lean muscle gain with a slight caloric surplus.</p>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-warning me-2"></i>Caloric Surplus (+300 to +500 kcal daily)</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-warning me-2"></i>High Protein Intake (2.0g per kg of bodyweight)</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-warning me-2"></i>Complex Carbohydrates (Oats, Rice, Sweet Potatoes)</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-warning me-2"></i>Healthy Fats (Avocado, Nuts, Olive Oil)</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card glass-panel p-4 border-0 h-100 tilt-card">
                    <h3 class="text-warning mb-4"><i class="fa-solid fa-fire-flame-curved me-2"></i>THE SHREDDING PROTOCOL</h3>
                    <p class="text-secondary">Designed for fat loss while retaining skeletal muscle mass. Focuses on metabolic speed and glycogen conservation.</p>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i>Caloric Deficit (-300 to -500 kcal daily)</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i>Extremely High Protein (2.2g per kg of bodyweight)</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i>Moderate Carbs timed post-workout</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-info me-2"></i>High volume fibrous vegetables for satiety</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 12. Blog Section -->
<section id="blog" class="py-5" style="background: var(--dark-bg);">
    <div class="container py-5">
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
                        <div class="p-4 d-flex flex-column h-100">
                            <small class="text-info"><?= date('F d, Y', strtotime($b['created_at'])) ?></small>
                            <h4 class="text-white my-2"><?= $b['title'] ?></h4>
                            <p class="text-secondary text-sm mb-4"><?= substr(strip_tags($b['content']), 0, 100) ?>...</p>
                            <a href="/blog/<?= $b['slug'] ?>" class="btn btn-outline-info btn-sm mt-auto w-fit align-self-start">Read Article</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 13. FAQ Section -->
<section id="faq" class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">Support</span>
            <h2 class="section-title">FREQUENTLY ASKED QUESTIONS</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion accordion-flush glass-panel p-3 border-0" id="faqAccordion">
                    
                    <div class="accordion-item bg-transparent border-bottom border-secondary py-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-transparent text-white border-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What are the gym opening hours?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary">
                                Apex Gym is open 24 hours a day, 7 days a week for all Elite and VIP members. Starter members can access the floor from 6:00 AM to 6:00 PM.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent border-bottom border-secondary py-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-transparent text-white border-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Can I switch or cancel my plan anytime?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary">
                                Yes. You can upgrade, downgrade, or cancel your monthly plans at any time via your member dashboard without any hidden costs or penalties.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent border-bottom border-secondary py-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-transparent text-white border-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you provide personal trainer matching?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary">
                                Absolutely. Based on your profile measurements and fitness goals logged, our administrator assigns dedicated trainer coaching profiles to guide you.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- 14. Contact Section -->
<section id="contact" class="py-5 bg-parallax-contact">
    <div class="container py-5">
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

<!-- Inline CSS rules -->
<style>
.w-fit {
    width: fit-content;
}
.hover-zoom:hover {
    transform: scale(1.06);
}
.accordion-button::after {
    filter: invert(1);
}
.accordion-button:not(.collapsed) {
    color: var(--neon-blue) !important;
    box-shadow: none !important;
}
</style>

<!-- BMI unit toggle JS -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitSelector = document.getElementById('unitSelector');
    const weightLabel = document.getElementById('weightLabel');
    const heightLabel = document.getElementById('heightLabel');

    if (unitSelector && weightLabel && heightLabel) {
        unitSelector.addEventListener('change', () => {
            if (unitSelector.value === 'metric') {
                weightLabel.textContent = 'Weight (kg)';
                heightLabel.textContent = 'Height (cm)';
            } else {
                weightLabel.textContent = 'Weight (lbs)';
                heightLabel.textContent = 'Height (inches)';
            }
        });
    }
});
</script>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
