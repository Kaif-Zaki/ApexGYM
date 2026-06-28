<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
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
                            </h2>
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

<style>
.accordion-button::after {
    filter: invert(1);
}
.accordion-button:not(.collapsed) {
    color: var(--neon-blue) !important;
    box-shadow: none !important;
}
</style>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
