<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-user-tie text-warning me-2"></i>Trainer Management</h2>
        <p class="text-secondary">Manage trainer profiles, specializations, biographies, ratings, and account status.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#trainerModal" onclick="clearTrainerForm()">
            <i class="fa-solid fa-user-plus me-2"></i>Add Gym Coach
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Gym Coaches Directory</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Coach</th>
                    <th>Specialization</th>
                    <th>Experience</th>
                    <th>Phone</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($trainers)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-3">No trainers profiles created.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($trainers as $t): ?>
                        <tr id="trainer-row-<?= $t['id'] ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $t['avatar'] ?>" alt="<?= $t['name'] ?>" class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                    <div>
                                        <strong class="text-white d-block"><?= $t['name'] ?></strong>
                                        <small class="text-secondary d-block"><?= $t['email'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= $t['specialization'] ?></td>
                            <td><?= $t['experience'] ?></td>
                            <td><?= $t['phone'] ?></td>
                            <td><i class="fa-solid fa-star text-warning me-1"></i><?= $t['rating'] ?></td>
                            <td>
                                <?php if ($t['status'] === 'active'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Suspended</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-outline-info btn-sm me-2" onclick="editTrainer(<?= htmlspecialchars(json_encode($t)) ?>)"><i class="fa-solid fa-edit"></i></button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteTrainer(<?= $t['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Trainer Modal -->
<div class="modal fade" id="trainerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="trainerModalTitle">Add Gym Coach</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adminTrainerForm" enctype="multipart/form-data">
                    <?= CSRF::input() ?>
                    <input type="hidden" name="id" id="trainerIdInput" value="0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Full Name</label>
                            <input type="text" name="name" id="trainerNameInput" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Email Address</label>
                            <input type="email" name="email" id="trainerEmailInput" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Phone Number</label>
                            <input type="tel" name="phone" id="trainerPhoneInput" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Experience Duration</label>
                            <input type="text" name="experience" id="trainerExperienceInput" class="form-control form-control-custom" placeholder="e.g. 5 Years">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Specialization Focus</label>
                            <input type="text" name="specialization" id="trainerSpecializationInput" class="form-control form-control-custom" placeholder="e.g. Yoga & Pilates">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Coach Status</label>
                            <select name="status" id="trainerStatusInput" class="form-select form-select-custom form-control-custom">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary">Biography Overview</label>
                            <textarea name="bio" id="trainerBioInput" rows="3" class="form-control form-control-custom" placeholder="Biographical details..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Upload Profile Photo</label>
                            <input type="file" name="avatar" accept="image/*" class="form-control form-control-custom">
                            <div id="trainerAvatarPreviewWrapper" class="mt-2 d-none">
                                <span class="text-secondary d-block mb-1">Current Photo:</span>
                                <img id="trainerAvatarPreview" src="" alt="Trainer Avatar" class="rounded border border-secondary" style="max-height: 100px; max-width: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-6" id="trainerPasswordWrapper">
                            <label class="form-label text-secondary">Account Password (Required for additions)</label>
                            <input type="password" name="password" id="trainerPasswordInput" class="form-control form-control-custom" placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-4">Save Trainer Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const trainerModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('trainerModal')) : null;

function clearTrainerForm() {
    document.getElementById('trainerIdInput').value = '0';
    document.getElementById('trainerNameInput').value = '';
    document.getElementById('trainerEmailInput').value = '';
    document.getElementById('trainerPhoneInput').value = '';
    document.getElementById('trainerExperienceInput').value = '';
    document.getElementById('trainerSpecializationInput').value = '';
    document.getElementById('trainerBioInput').value = '';
    document.getElementById('trainerPasswordInput').value = '';
    document.getElementById('trainerStatusInput').value = 'active';
    document.getElementById('trainerModalTitle').textContent = 'Add Gym Coach';
    
    const previewWrapper = document.getElementById('trainerAvatarPreviewWrapper');
    if (previewWrapper) previewWrapper.classList.add('d-none');
}

function editTrainer(t) {
    clearTrainerForm();
    document.getElementById('trainerIdInput').value = t.id;
    document.getElementById('trainerNameInput').value = t.name;
    document.getElementById('trainerEmailInput').value = t.email;
    document.getElementById('trainerPhoneInput').value = t.phone || '';
    document.getElementById('trainerExperienceInput').value = t.experience || '';
    document.getElementById('trainerSpecializationInput').value = t.specialization || '';
    document.getElementById('trainerBioInput').value = t.bio || '';
    document.getElementById('trainerStatusInput').value = t.status;
    document.getElementById('trainerModalTitle').textContent = 'Modify Coach: ' + t.name;
    
    const previewWrapper = document.getElementById('trainerAvatarPreviewWrapper');
    const previewImg = document.getElementById('trainerAvatarPreview');
    if (t.avatar) {
        previewImg.src = t.avatar;
        previewWrapper.classList.remove('d-none');
    } else {
        previewWrapper.classList.add('d-none');
    }
    
    if (trainerModal) trainerModal.show();
}

document.addEventListener('DOMContentLoaded', () => {
    const adminTrainerForm = document.getElementById('adminTrainerForm');
    if (adminTrainerForm) {
        adminTrainerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminTrainerForm);

            fetch('/api/admin/trainer/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (trainerModal) trainerModal.hide();
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Unable to save trainer profiles.', 'error');
            });
        });
    }
});

function deleteTrainer(id) {
    SwalCustom.fire({
        title: 'Delete Trainer',
        text: 'Are you sure you want to delete this trainer? Member assignments and classes schedules linked to this trainer profile will be updated.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/trainer/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('trainer-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Trainer deletion failed.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
