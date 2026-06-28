<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-users text-warning me-2"></i>Member Management</h2>
        <p class="text-secondary">Register new members, modify active plans, assign workout routines and diet charts.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#memberModal" onclick="clearMemberForm()">
            <i class="fa-solid fa-user-plus me-2"></i>Register New Member
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Registered Members Directory</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Member Profile</th>
                    <th>Plan Subscription</th>
                    <th>Expiry Date</th>
                    <th>Membership</th>
                    <th>Account Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">No members registered yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $m): ?>
                        <tr id="member-row-<?= $m['id'] ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $m['avatar'] ?: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop' ?>" alt="<?= $m['name'] ?>" class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                    <div>
                                        <strong class="text-white d-block"><?= $m['name'] ?></strong>
                                        <small class="text-secondary d-block"><?= $m['email'] ?></small>
                                        <small class="text-info"><?= $m['phone'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= $m['plan_name'] ?: 'No Plan Selected' ?></td>
                            <td><?= $m['membership_expiry'] ?: '-' ?></td>
                            <td>
                                <?php if ($m['membership_status'] === 'active'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning"><?= ucfirst($m['membership_status'] ?? 'pending') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($m['status'] === 'active'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Suspended</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark">
                                        <li><button class="dropdown-item" onclick="editMember(<?= htmlspecialchars(json_encode($m)) ?>)"><i class="fa-solid fa-user-pen me-2"></i>Edit Details</button></li>
                                        <li><button class="dropdown-item" onclick="openAssignModal(<?= $m['id'] ?>, 'workout', '<?= $m['name'] ?>')"><i class="fa-solid fa-dumbbell me-2"></i>Assign Workout</button></li>
                                        <li><button class="dropdown-item" onclick="openAssignModal(<?= $m['id'] ?>, 'diet', '<?= $m['name'] ?>')"><i class="fa-solid fa-plate-wheat me-2"></i>Assign Diet Chart</button></li>
                                        <li><hr class="dropdown-divider border-secondary"></li>
                                        <li><button class="dropdown-item text-danger" onclick="deleteMember(<?= $m['id'] ?>)"><i class="fa-solid fa-trash me-2"></i>Delete Account</button></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Member Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="memberModalTitle">Register New Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adminMemberForm">
                    <?= CSRF::input() ?>
                    <input type="hidden" name="id" id="memberIdInput" value="0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Full Name</label>
                            <input type="text" name="name" id="memberNameInput" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Email Address</label>
                            <input type="email" name="email" id="memberEmailInput" class="form-control form-control-custom" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Phone Number</label>
                            <input type="tel" name="phone" id="memberPhoneInput" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Date of Birth</label>
                            <input type="date" name="dob" id="memberDobInput" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Gender</label>
                            <select name="gender" id="memberGenderInput" class="form-select form-select-custom form-control-custom">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Account Status</label>
                            <select name="status" id="memberStatusInput" class="form-select form-select-custom form-control-custom">
                                <option value="active">Active</option>
                                <option value="inactive">Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Membership Subscription Package</label>
                            <select name="membership_plan_id" id="memberPlanInput" class="form-select form-select-custom form-control-custom">
                                <option value="">Select Plan</option>
                                <?php foreach ($plans as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['name'] ?> ($<?= $p['price'] ?>/mo)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Membership Expiry Date (YYYY-MM-DD)</label>
                            <input type="date" name="membership_expiry" id="memberExpiryInput" class="form-control form-control-custom">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary">Physical Address</label>
                            <input type="text" name="address" id="memberAddressInput" class="form-control form-control-custom">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary">Fitness Goals Objective</label>
                            <textarea name="fitness_goal" id="memberGoalInput" rows="2" class="form-control form-control-custom"></textarea>
                        </div>
                        <div class="col-12" id="passwordWrapper">
                            <label class="form-label text-secondary">Password (Leave empty to keep current during updates)</label>
                            <input type="password" name="password" id="memberPasswordInput" class="form-control form-control-custom" placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-4">Save Member Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Assign Plan Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="assignModalTitle">Assign Plan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assignPlanForm">
                    <?= CSRF::input() ?>
                    <input type="hidden" name="member_id" id="assignMemberIdInput" value="0">
                    <input type="hidden" name="type" id="assignTypeInput" value="">
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary">Plan Title</label>
                        <input type="text" name="title" class="form-control form-control-custom" placeholder="e.g. Strength Split A" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary">Description / Objectives Summary</label>
                        <textarea name="description" rows="3" class="form-control form-control-custom" placeholder="Provide description..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-3">Assign custom plan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const memberModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('memberModal')) : null;
const assignModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('assignModal')) : null;

function clearMemberForm() {
    document.getElementById('memberIdInput').value = '0';
    document.getElementById('memberNameInput').value = '';
    document.getElementById('memberEmailInput').value = '';
    document.getElementById('memberPhoneInput').value = '';
    document.getElementById('memberDobInput').value = '';
    document.getElementById('memberAddressInput').value = '';
    document.getElementById('memberGoalInput').value = '';
    document.getElementById('memberExpiryInput').value = '';
    document.getElementById('memberPlanInput').value = '';
    document.getElementById('memberStatusInput').value = 'active';
    document.getElementById('memberPasswordInput').value = '';
    document.getElementById('memberModalTitle').textContent = 'Register New Member';
}

function editMember(m) {
    clearMemberForm();
    document.getElementById('memberIdInput').value = m.id;
    document.getElementById('memberNameInput').value = m.name;
    document.getElementById('memberEmailInput').value = m.email;
    document.getElementById('memberPhoneInput').value = m.phone || '';
    document.getElementById('memberDobInput').value = m.dob || '';
    document.getElementById('memberGenderInput').value = m.gender || 'Male';
    document.getElementById('memberAddressInput').value = m.address || '';
    document.getElementById('memberGoalInput').value = m.fitness_goal || '';
    document.getElementById('memberExpiryInput').value = m.membership_expiry || '';
    document.getElementById('memberPlanInput').value = m.membership_plan_id || '';
    document.getElementById('memberStatusInput').value = m.status;
    document.getElementById('memberModalTitle').textContent = 'Modify Member: ' + m.name;
    
    if (memberModal) memberModal.show();
}

function openAssignModal(memberId, type, memberName) {
    document.getElementById('assignMemberIdInput').value = memberId;
    document.getElementById('assignTypeInput').value = type;
    document.getElementById('assignModalTitle').textContent = 'Assign Custom ' + (type === 'workout' ? 'Workout' : 'Diet') + ' to ' + memberName;
    if (assignModal) assignModal.show();
}

// Handler admin operations submits
document.addEventListener('DOMContentLoaded', () => {
    
    const adminMemberForm = document.getElementById('adminMemberForm');
    if (adminMemberForm) {
        adminMemberForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminMemberForm);

            fetch('/api/admin/member/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (memberModal) memberModal.hide();
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to save member details.', 'error');
            });
        });
    }

    const assignPlanForm = document.getElementById('assignPlanForm');
    if (assignPlanForm) {
        assignPlanForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(assignPlanForm);

            fetch('/api/admin/assign-plans', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (assignModal) assignModal.hide();
                    SwalCustom.fire('Assigned', data.message, 'success');
                    assignPlanForm.reset();
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Unable to complete assignments.', 'error');
            });
        });
    }
});

function deleteMember(id) {
    SwalCustom.fire({
        title: 'Delete Member Account',
        text: 'Are you sure you want to permanently delete this user? All check-in logs, payments, workouts and diet profiles will be destroyed.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/member/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('member-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Account removal failed.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
