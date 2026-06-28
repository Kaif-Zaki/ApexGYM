<?php require_once APP_ROOT . '/Views/layout/member_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-plate-wheat text-info me-2"></i>My Diet Plans</h2>
        <p class="text-secondary">Custom nutrition tables configured to achieve healthy BMI ranges.</p>
    </div>
</div>

<?php if (empty($diet_plans)): ?>
    <div class="card glass-panel p-5 border-0 text-center">
        <i class="fa-solid fa-clipboard-question text-secondary fs-1 mb-3"></i>
        <h4 class="text-white">No Diet Plan Assigned</h4>
        <p class="text-secondary">Ask your trainer or admin to assign a nutritional chart matching your targets.</p>
    </div>
<?php else: ?>
    <?php foreach ($diet_plans as $dpData): ?>
        <?php $plan = $dpData['plan']; $details = $dpData['details']; ?>
        <div class="card glass-panel p-4 border-0 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="text-white mb-1"><?= $plan['title'] ?></h3>
                    <p class="text-secondary mb-0"><?= $plan['description'] ?></p>
                </div>
                <span class="badge bg-secondary"><?= date('M d, Y', strtotime($plan['created_at'])) ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Meal Timing</th>
                            <th>Food Items</th>
                            <th>Calories (kcal)</th>
                            <th>Protein</th>
                            <th>Carbs</th>
                            <th>Fats</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($details)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-3">No meal data added to this plan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($details as $d): ?>
                                <tr>
                                    <td><strong class="text-info"><?= $d['day'] ?></strong></td>
                                    <td><span class="badge bg-secondary px-2 py-1 text-white"><?= $d['meal_time'] ?></span></td>
                                    <td><?= $d['food_items'] ?></td>
                                    <td><strong class="text-warning"><?= $d['calories'] ?> kcal</strong></td>
                                    <td><?= $d['protein'] ?>g</td>
                                    <td><?= $d['carbs'] ?>g</td>
                                    <td><?= $d['fats'] ?>g</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once APP_ROOT . '/Views/layout/member_footer.php'; ?>
