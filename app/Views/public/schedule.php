<?php require_once APP_ROOT . '/Views/layout/header.php'; ?>

<section class="py-5" style="margin-top: 100px;">
    <div class="container py-4">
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

<?php require_once APP_ROOT . '/Views/layout/footer.php'; ?>
