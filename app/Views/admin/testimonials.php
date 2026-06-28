<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-comment-dots text-warning me-2"></i>Testimonials Moderation</h2>
        <p class="text-secondary">Approve or reject client reviews before showing them on the homepage.</p>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Client Testimonials Directory</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Content Feedback</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($testimonials)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">No testimonials submitted.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($testimonials as $t): ?>
                        <tr id="testimonial-row-<?= $t['id'] ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $t['avatar'] ?: 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop' ?>" alt="<?= $t['name'] ?>" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                    <div>
                                        <strong class="text-white d-block"><?= $t['name'] ?></strong>
                                        <small class="text-secondary"><?= $t['role'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary text-sm italic" style="max-width: 350px;">"<?= $t['content'] ?>"</td>
                            <td><i class="fa-solid fa-star text-warning me-1"></i><?= $t['rating'] ?>/5</td>
                            <td>
                                <?php if ($t['status'] === 'approved'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Pending Review</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($t['status'] === 'pending'): ?>
                                    <button class="btn btn-outline-success btn-sm me-2" onclick="approveTestimonial(<?= $t['id'] ?>)"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm me-2" onclick="rejectTestimonial(<?= $t['id'] ?>)"><i class="fa-solid fa-xmark me-1"></i>Reject</button>
                                <?php endif; ?>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteTestimonial(<?= $t['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function approveTestimonial(id) {
    updateStatus(id, 'approved');
}

function rejectTestimonial(id) {
    updateStatus(id, 'pending');
}

function updateStatus(id, status) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('status', status);
    formData.append('csrf_token', '<?= CSRF::generate() ?>');

    fetch('/api/admin/testimonial/status', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            SwalCustom.fire('Updated', data.message, 'success').then(() => {
                window.location.reload();
            });
        } else {
            SwalCustom.fire('Error', data.message, 'error');
        }
    })
    .catch(err => {
        console.error(err);
        SwalCustom.fire('Error', 'Testimonial status update failed.', 'error');
    });
}

function deleteTestimonial(id) {
    SwalCustom.fire({
        title: 'Delete Testimonial',
        text: 'Are you sure you want to delete this testimonial? It will no longer display on public listings.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/testimonial/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('testimonial-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to delete review.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
