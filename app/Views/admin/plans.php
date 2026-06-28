<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-tags text-warning me-2"></i>Membership Plans</h2>
        <p class="text-secondary">Create or edit gym packages, change subscription rates, and list plan feature descriptions.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#planModal" onclick="clearPlanForm()">
            <i class="fa-solid fa-plus me-2"></i>Create New Package
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Pricing Packages Directory</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Package Name</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Description</th>
                    <th>Features List</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($plans)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">No plans created.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($plans as $p): ?>
                        <tr id="plan-row-<?= $p['id'] ?>">
                            <td><strong class="text-white"><?= $p['name'] ?></strong></td>
                            <td><strong class="text-info">$<?= $p['price'] ?></strong></td>
                            <td><?= $p['duration_months'] ?> Months</td>
                            <td class="text-secondary text-sm"><?= $p['description'] ?></td>
                            <td>
                                <ul class="list-unstyled mb-0 text-xs text-secondary">
                                    <?php foreach (explode(',', $p['features']) as $f): ?>
                                        <li><i class="fa-solid fa-check text-info me-1"></i><?= trim($f) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td>
                                <button class="btn btn-outline-info btn-sm me-2" onclick="editPlan(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="fa-solid fa-edit"></i></button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deletePlan(<?= $p['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Plan Modal -->
<div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="planModalTitle">Create New Package</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adminPlanForm">
                    <?= CSRF::input() ?>
                    <input type="hidden" name="id" id="planIdInput" value="0">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Plan Name</label>
                        <input type="text" name="name" id="planNameInput" class="form-control form-control-custom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Subscription Rate Price ($)</label>
                        <input type="number" step="0.01" name="price" id="planPriceInput" class="form-control form-control-custom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Duration (Months)</label>
                        <input type="number" name="duration_months" id="planDurationInput" class="form-control form-control-custom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Short Description</label>
                        <input type="text" name="description" id="planDescriptionInput" class="form-control form-control-custom">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Plan Features (Comma separated)</label>
                        <textarea name="features" id="planFeaturesInput" rows="3" class="form-control form-control-custom" placeholder="e.g. Free Wi-Fi,Squat Racks,Personal Trainer"></textarea>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-3">Save Plan Package</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const planModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('planModal')) : null;

function clearPlanForm() {
    document.getElementById('planIdInput').value = '0';
    document.getElementById('planNameInput').value = '';
    document.getElementById('planPriceInput').value = '';
    document.getElementById('planDurationInput').value = '1';
    document.getElementById('planDescriptionInput').value = '';
    document.getElementById('planFeaturesInput').value = '';
    document.getElementById('planModalTitle').textContent = 'Create New Package';
}

function editPlan(p) {
    clearPlanForm();
    document.getElementById('planIdInput').value = p.id;
    document.getElementById('planNameInput').value = p.name;
    document.getElementById('planPriceInput').value = p.price;
    document.getElementById('planDurationInput').value = p.duration_months;
    document.getElementById('planDescriptionInput').value = p.description || '';
    document.getElementById('planFeaturesInput').value = p.features || '';
    document.getElementById('planModalTitle').textContent = 'Modify Plan: ' + p.name;
    
    if (planModal) planModal.show();
}

document.addEventListener('DOMContentLoaded', () => {
    const adminPlanForm = document.getElementById('adminPlanForm');
    if (adminPlanForm) {
        adminPlanForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminPlanForm);

            fetch('/api/admin/plan/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (planModal) planModal.hide();
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Unable to edit membership plans.', 'error');
            });
        });
    }
});

function deletePlan(id) {
    SwalCustom.fire({
        title: 'Delete Membership Plan',
        text: 'Are you sure you want to delete this plan? Active member subscriptions mapped to this plan ID will remain active until expiration.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/plan/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('plan-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Plan deletion failed.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
