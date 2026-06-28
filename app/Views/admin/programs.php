<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-calendar-days text-warning me-2"></i>Programs & Schedules</h2>
        <p class="text-secondary">Manage fitness programs classes and weekly timing schedules.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Col 1: Programs Manager -->
    <div class="col-lg-6">
        <div class="card glass-panel p-5 border-0 mb-4">
            <h5 class="text-white mb-4" id="programFormTitle"><i class="fa-solid fa-dumbbell text-info me-2"></i>Create New Fitness Program</h5>
            <form id="adminProgramForm" enctype="multipart/form-data">
                <?= CSRF::input() ?>
                <input type="hidden" name="id" id="programIdInput" value="0">
                <div class="mb-3">
                    <label class="form-label text-secondary">Program Name</label>
                    <input type="text" name="name" id="programNameInput" class="form-control form-control-custom" placeholder="e.g. Strength Conditioning" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Description</label>
                    <textarea name="description" id="programDescInput" rows="3" class="form-control form-control-custom" placeholder="Briefly describe target group & goals..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Assigned Head Trainer</label>
                    <select name="trainer_id" id="programTrainerInput" class="form-select form-select-custom form-control-custom" required>
                        <option value="">-- Choose Coach --</option>
                        <?php foreach ($trainers as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= $t['name'] ?> (<?= $t['specialization'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Upload Card Banner Photo</label>
                    <input type="file" name="image" id="programImageInput" accept="image/*" class="form-control form-control-custom" required>
                    <div id="programImagePreviewWrapper" class="mt-2 d-none">
                        <span class="text-secondary d-block mb-1">Current Banner Image:</span>
                        <img id="programImagePreview" src="" alt="Program Banner" class="rounded border border-secondary" style="max-height: 80px; max-width: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" id="programSubmitBtn" class="btn btn-neon-blue w-100 py-3">Add Program Card</button>
                    <button type="button" id="programCancelBtn" class="btn btn-outline-secondary py-3 px-4 d-none" onclick="cancelProgramEdit()">Cancel</button>
                </div>
            </form>
        </div>

        <div class="card glass-panel p-5 border-0">
            <h5 class="text-white mb-4">Active Programs</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Class Name</th>
                            <th>Head Coach</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($programs)): ?>
                            <tr>
                                <td colspan="4" class="text-secondary text-center">No program categories registered.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($programs as $p): ?>
                                <tr id="program-row-<?= $p['id'] ?>">
                                    <td>
                                        <img src="<?= $p['image_url'] ?>" alt="" class="rounded" style="width: 50px; height: 35px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <strong class="text-white"><?= $p['name'] ?></strong>
                                    </td>
                                    <td><span class="text-secondary"><?= $p['trainer_name'] ?></span></td>
                                    <td>
                                        <button class="btn btn-outline-info btn-xs py-1 px-2 me-1" onclick="editProgram(<?= htmlspecialchars(json_encode($p)) ?>)">
                                            <i class="fa-solid fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-outline-danger btn-xs py-1 px-2" onclick="deleteProgram(<?= $p['id'] ?>)">
                                            <i class="fa-solid fa-trash"></i> Remove
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Col 2: Schedules Manager -->
    <div class="col-lg-6">
        <div class="card glass-panel p-5 border-0 mb-4">
            <h5 class="text-white mb-4"><i class="fa-solid fa-clock text-info me-2"></i>Schedule Class Timing</h5>
            <form id="adminScheduleForm">
                <?= CSRF::input() ?>
                <div class="mb-3">
                    <label class="form-label text-secondary">Select Program</label>
                    <select name="program_id" class="form-select form-select-custom form-control-custom" required>
                        <option value="">-- Choose Program --</option>
                        <?php foreach ($programs as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Day of Week</label>
                    <select name="day_of_week" class="form-select form-select-custom form-control-custom" required>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Start Time</label>
                        <input type="time" name="start_time" class="form-control form-control-custom" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">End Time</label>
                        <input type="time" name="end_time" class="form-control form-control-custom" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Class Capacity (Max Members)</label>
                    <input type="number" name="capacity" class="form-control form-control-custom" value="15" min="1" required>
                </div>
                <button type="submit" class="btn btn-neon-orange w-100 py-3">Publish Timing Slot</button>
            </form>
        </div>

        <div class="card glass-panel p-5 border-0">
            <h5 class="text-white mb-4">Timetable Matrix</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Day</th>
                            <th>Time Block</th>
                            <th>Capacity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($schedules)): ?>
                            <tr>
                                <td colspan="5" class="text-secondary text-center">No schedule blocks registered.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($schedules as $s): ?>
                                <tr id="schedule-row-<?= $s['id'] ?>">
                                    <td><strong class="text-white"><?= $s['program_name'] ?></strong></td>
                                    <td><span class="badge bg-secondary"><?= $s['day_of_week'] ?></span></td>
                                    <td><span class="text-info"><?= $s['start_time'] ?> - <?= $s['end_time'] ?></span></td>
                                    <td><span class="text-secondary"><?= $s['capacity'] ?> slots</span></td>
                                    <td>
                                        <button class="btn btn-outline-danger btn-xs py-1 px-2" onclick="deleteSchedule(<?= $s['id'] ?>)">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function editProgram(p) {
    document.getElementById('programIdInput').value = p.id;
    document.getElementById('programNameInput').value = p.name;
    document.getElementById('programDescInput').value = p.description;
    document.getElementById('programTrainerInput').value = p.trainer_id;
    
    // Cover image is optional when editing
    document.getElementById('programImageInput').required = false;
    
    // Show image preview if exists
    const previewWrapper = document.getElementById('programImagePreviewWrapper');
    const previewImg = document.getElementById('programImagePreview');
    if (p.image_url) {
        previewImg.src = p.image_url;
        previewWrapper.classList.remove('d-none');
    } else {
        previewWrapper.classList.add('d-none');
    }
    
    // Change form labels
    document.getElementById('programFormTitle').innerHTML = '<i class="fa-solid fa-dumbbell text-info me-2"></i>Modify Fitness Program';
    document.getElementById('programSubmitBtn').textContent = 'Update Program Card';
    document.getElementById('programCancelBtn').classList.remove('d-none');
    
    // Scroll to form smoothly
    document.getElementById('adminProgramForm').scrollIntoView({ behavior: 'smooth' });
}

function cancelProgramEdit() {
    document.getElementById('programIdInput').value = '0';
    document.getElementById('programNameInput').value = '';
    document.getElementById('programDescInput').value = '';
    document.getElementById('programTrainerInput').value = '';
    document.getElementById('programImageInput').value = '';
    document.getElementById('programImageInput').required = true;
    document.getElementById('programImagePreviewWrapper').classList.add('d-none');
    
    document.getElementById('programFormTitle').innerHTML = '<i class="fa-solid fa-dumbbell text-info me-2"></i>Create New Fitness Program';
    document.getElementById('programSubmitBtn').textContent = 'Add Program Card';
    document.getElementById('programCancelBtn').classList.add('d-none');
}
document.addEventListener('DOMContentLoaded', () => {
    // Save program card handler
    const adminProgramForm = document.getElementById('adminProgramForm');
    if (adminProgramForm) {
        adminProgramForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminProgramForm);

            fetch('/api/admin/program/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to publish program.', 'error');
            });
        });
    }

    // Save schedule timing handler
    const adminScheduleForm = document.getElementById('adminScheduleForm');
    if (adminScheduleForm) {
        adminScheduleForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminScheduleForm);

            fetch('/api/admin/schedule/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to assign timetable slot.', 'error');
            });
        });
    }
});

// Delete program category
function deleteProgram(id) {
    SwalCustom.fire({
        title: 'Remove Program?',
        text: 'This will remove the program category and any assigned classes. Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/program/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('program-row-' + id);
                    if (row) row.remove();
                    SwalCustom.fire('Removed', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to remove program.', 'error');
            });
        }
    });
}

// Delete schedule block
function deleteSchedule(id) {
    SwalCustom.fire({
        title: 'Delete Class Slot?',
        text: 'Are you sure you want to delete this schedule slot?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete Slot',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/schedule/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('schedule-row-' + id);
                    if (row) row.remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to delete schedule slot.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
