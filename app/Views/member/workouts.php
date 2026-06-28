<?php require_once APP_ROOT . '/Views/layout/member_header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-dumbbell text-info me-2"></i>My Workout Plans</h2>
        <p class="text-secondary">Execute training programs created specifically for your target weight targets.</p>
    </div>
</div>

<?php if (empty($workout_plans)): ?>
    <div class="card glass-panel p-5 border-0 text-center">
        <i class="fa-solid fa-clipboard-question text-secondary fs-1 mb-3"></i>
        <h4 class="text-white">No Assigned Workouts</h4>
        <p class="text-secondary">Your training program is currently being reviewed by the gym administrators. Check back shortly!</p>
    </div>
<?php else: ?>
    <?php foreach ($workout_plans as $wpData): ?>
        <?php $plan = $wpData['plan']; $details = $wpData['details']; ?>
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
                            <th>Exercise Name</th>
                            <th>Sets</th>
                            <th>Reps Target</th>
                            <th>Weight Load</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($details)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-3">No exercises added to this plan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($details as $d): ?>
                                <tr>
                                    <td><strong class="text-info"><?= $d['day'] ?></strong></td>
                                    <td><?= $d['exercise_name'] ?></td>
                                    <td><?= $d['sets'] ?></td>
                                    <td><?= $d['reps'] ?></td>
                                    <td><span class="badge bg-dark border border-secondary text-white"><?= $d['weight'] ?></span></td>
                                    <td class="text-secondary text-xs italic">"<?= $d['notes'] ?>"</td>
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
