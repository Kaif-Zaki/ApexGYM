<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-white mb-1"><i class="fa-solid fa-newspaper text-warning me-2"></i>Blog Management</h2>
        <p class="text-secondary">Publish articles, edit contents, upload cover images, and update articles status.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-neon-blue w-100 py-3" data-bs-toggle="modal" data-bs-target="#blogModal" onclick="clearBlogForm()">
            <i class="fa-solid fa-plus me-2"></i>Write New Article
        </button>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Articles Directory</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>Cover Image</th>
                    <th>Title</th>
                    <th>Date Published</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($blogs)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">No articles published.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($blogs as $b): ?>
                        <tr id="blog-row-<?= $b['id'] ?>">
                            <td>
                                <?php if ($b['image_url']): ?>
                                    <img src="<?= $b['image_url'] ?>" alt="<?= $b['title'] ?>" class="rounded border border-secondary" style="width: 80px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <span class="text-secondary">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><strong class="text-white"><?= $b['title'] ?></strong></td>
                            <td><?= date('Y-m-d H:i', strtotime($b['created_at'])) ?></td>
                            <td>
                                <?php if ($b['status'] === 'published'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-outline-info btn-sm me-2" onclick="editBlog(<?= htmlspecialchars(json_encode($b)) ?>)"><i class="fa-solid fa-edit"></i></button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteBlog(<?= $b['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Blog Modal -->
<div class="modal fade" id="blogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel p-4 border border-secondary" style="background: var(--dark-surface);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="blogModalTitle">Write New Article</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adminBlogForm" enctype="multipart/form-data">
                    <?= CSRF::input() ?>
                    <input type="hidden" name="id" id="blogIdInput" value="0">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Article Title</label>
                        <input type="text" name="title" id="blogTitleInput" class="form-control form-control-custom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Upload Cover Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control form-control-custom">
                        <div id="blogImagePreviewWrapper" class="mt-2 d-none">
                            <span class="text-secondary d-block mb-1">Current Cover Image:</span>
                            <img id="blogImagePreview" src="" alt="Blog Cover" class="rounded border border-secondary" style="max-height: 120px; max-width: 100%; object-fit: cover;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Article Status</label>
                        <select name="status" id="blogStatusInput" class="form-select form-select-custom form-control-custom">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Article Content Markup</label>
                        <textarea name="content" id="blogContentInput" rows="8" class="form-control form-control-custom" placeholder="Type content..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-neon-blue w-100 py-3 mt-3">Save Article</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const blogModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(document.getElementById('blogModal')) : null;

function clearBlogForm() {
    document.getElementById('blogIdInput').value = '0';
    document.getElementById('blogTitleInput').value = '';
    document.getElementById('blogStatusInput').value = 'published';
    document.getElementById('blogContentInput').value = '';
    document.getElementById('blogModalTitle').textContent = 'Write New Article';
    const previewWrapper = document.getElementById('blogImagePreviewWrapper');
    if (previewWrapper) previewWrapper.classList.add('d-none');
}

function editBlog(b) {
    clearBlogForm();
    document.getElementById('blogIdInput').value = b.id;
    document.getElementById('blogTitleInput').value = b.title;
    document.getElementById('blogStatusInput').value = b.status;
    document.getElementById('blogContentInput').value = b.content;
    document.getElementById('blogModalTitle').textContent = 'Modify Article: ' + b.title;
    
    const previewWrapper = document.getElementById('blogImagePreviewWrapper');
    const previewImg = document.getElementById('blogImagePreview');
    if (b.image_url) {
        previewImg.src = b.image_url;
        previewWrapper.classList.remove('d-none');
    } else {
        previewWrapper.classList.add('d-none');
    }
    
    if (blogModal) blogModal.show();
}

document.addEventListener('DOMContentLoaded', () => {
    const adminBlogForm = document.getElementById('adminBlogForm');
    if (adminBlogForm) {
        adminBlogForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminBlogForm);

            fetch('/api/admin/blog/save', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (blogModal) blogModal.hide();
                    SwalCustom.fire('Success', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Unable to save article details.', 'error');
            });
        });
    }
});

function deleteBlog(id) {
    SwalCustom.fire({
        title: 'Delete Blog Article',
        text: 'Are you sure you want to delete this article? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/blog/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('blog-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Article removal failed.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
