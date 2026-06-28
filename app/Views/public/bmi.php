<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitSelector = document.getElementById('unitSelector');
    const weightLabel = document.getElementById('weightLabel');
    const heightLabel = document.getElementById('heightLabel');

    unitSelector.addEventListener('change', () => {
        if (unitSelector.value === 'metric') {
            weightLabel.textContent = 'Weight (kg)';
            heightLabel.textContent = 'Height (cm)';
        } else {
            weightLabel.textContent = 'Weight (lbs)';
            heightLabel.textContent = 'Height (inches)';
        }
    });
});
</script>

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
