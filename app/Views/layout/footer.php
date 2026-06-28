    <!-- Public Footer Section -->
    <footer class="footer-section mt-5 border-top border-secondary py-5 bg-black">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <?php
                    $gymName = $settings['gym_name'] ?? 'APEX GYM';
                    $nameParts = explode(' ', $gymName, 2);
                    $brandFirst = $nameParts[0];
                    $brandSecond = $nameParts[1] ?? '';
                    ?>
                    <h3 class="navbar-brand-custom mb-3"><i class="fa-solid fa-dumbbell me-2"></i><?= htmlspecialchars($brandFirst) ?><span><?= htmlspecialchars($brandSecond) ?></span></h3>
                    <p class="text-secondary mb-4"><?= htmlspecialchars($settings['gym_name'] ?? 'Apex Gym & Fitness') ?> is an elite wellness center. Our facilities, trainers, and trackers provide the perfect ecosystem to build your ultimate self.</p>
                    <div class="social-icons">
                        <a href="<?= htmlspecialchars($settings['social_facebook'] ?? '#') ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= htmlspecialchars($settings['social_twitter'] ?? '#') ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-twitter"></i></a>
                        <a href="<?= htmlspecialchars($settings['social_instagram'] ?? '#') ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-instagram"></i></a>
                        <a href="<?= htmlspecialchars($settings['social_youtube'] ?? '#') ?>" target="_blank" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5 class="text-white mb-3">Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= $homePrefix ?>#about" class="text-secondary text-decoration-none hover-white">About Us</a></li>
                        <li><a href="<?= $homePrefix ?>#programs" class="text-secondary text-decoration-none hover-white">Fitness Programs</a></li>
                        <li><a href="<?= $homePrefix ?>#schedule" class="text-secondary text-decoration-none hover-white">Class Schedule</a></li>
                        <li><a href="<?= $homePrefix ?>#plans" class="text-secondary text-decoration-none hover-white">Membership Plans</a></li>
                        <li><a href="/login" class="text-secondary text-decoration-none hover-white">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-white mb-3">Fitness Tools</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= $homePrefix ?>#bmi" class="text-secondary text-decoration-none hover-white">BMI Calculator</a></li>
                        <li><a href="<?= $homePrefix ?>#nutrition" class="text-secondary text-decoration-none hover-white">Nutrition Plans</a></li>
                        <li><a href="<?= $homePrefix ?>#blog" class="text-secondary text-decoration-none hover-white">Blog Articles</a></li>
                        <li><a href="<?= $homePrefix ?>#faq" class="text-secondary text-decoration-none hover-white">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white mb-3">Find Us</h5>
                    <p class="text-secondary mb-2"><i class="fa-solid fa-location-dot text-primary me-2"></i> <?= htmlspecialchars($settings['gym_address'] ?? '101 Fitness Boulevard, Suite 500, Neon City') ?></p>
                    <p class="text-secondary mb-2"><i class="fa-solid fa-phone text-primary me-2"></i> <?= htmlspecialchars($settings['gym_phone'] ?? '+1 (555) 123-4567') ?></p>
                    <p class="text-secondary"><i class="fa-solid fa-envelope text-primary me-2"></i> <?= htmlspecialchars($settings['gym_email'] ?? 'contact@apexgym.com') ?></p>
                </div>
            </div>
            
            <hr class="border-secondary my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-secondary mb-0">&copy; <?= date('Y') ?> <?= htmlspecialchars($settings['gym_name'] ?? 'Apex Gym & Fitness') ?>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <a href="#" class="text-secondary text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-secondary text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts CDNs -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@srexi/purecounterjs@1.5.0/dist/purecounter_vanilla.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
    
    <!-- Custom JS Scripts -->
    <script src="/js/main.js"></script>
    <script src="/js/ajax.js"></script>
    
</body>
</html>
