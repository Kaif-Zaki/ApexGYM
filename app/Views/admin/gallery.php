<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-images text-warning me-2"></i>Gallery Management</h2>
        <p class="text-secondary">Manage training facility photos, cardio zones, and fitness programs visual highlights.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Image Upload Form -->
    <div class="col-lg-4">
        <div class="card glass-panel p-4 border-0">
            <h5 class="text-white mb-4">Upload New Image</h5>
            <form id="adminGalleryForm" enctype="multipart/form-data">
                <?= CSRF::input() ?>
                <div class="mb-3">
                    <label class="form-label text-secondary">Image Title</label>
                    <input type="text" name="title" class="form-control form-control-custom" placeholder="e.g. Cardio Row" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Category</label>
                    <select name="category" class="form-select form-select-custom form-control-custom" required>
                        <option value="Facilities">Facilities</option>
                        <option value="Cardio">Cardio Zone</option>
                        <option value="Strength">Strength Area</option>
                        <option value="Yoga">Yoga Studio</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Upload Photo</label>
                    <input type="file" name="photo" accept="image/*" class="form-control form-control-custom" required>
                </div>
                <button type="submit" class="btn btn-neon-blue w-100 py-3">Publish Photo</button>
            </form>
        </div>
    </div>

    <!-- Images Grid List -->
    <div class="col-lg-8">
        <div class="card glass-panel p-4 border-0">
            <h5 class="text-white mb-4">Active Gallery Media</h5>
            
            <div class="row g-3">
                <?php if (empty($gallery)): ?>
                    <div class="col-12 text-secondary text-center py-4">No images published.</div>
                <?php else: ?>
                    <?php foreach ($gallery as $item): ?>
                        <div class="col-sm-6 col-md-4" id="gallery-card-<?= $item['id'] ?>">
                            <div class="card bg-black bg-opacity-30 border border-secondary rounded-3 overflow-hidden position-relative h-100">
                                <img src="<?= $item['image_url'] ?>" alt="<?= $item['title'] ?>" class="w-100" style="height: 120px; object-fit: cover;">
                                <div class="p-2 text-center">
                                    <h6 class="text-white text-xs mb-1 text-truncate"><?= $item['title'] ?></h6>
                                    <span class="badge bg-secondary mb-2" style="font-size:0.75rem"><?= $item['category'] ?></span>
                                    <button class="btn btn-outline-danger btn-xs w-100 py-1" onclick="deleteGallery(<?= $item['id'] ?>)"><i class="fa-solid fa-trash me-1"></i>Remove</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const adminGalleryForm = document.getElementById('adminGalleryForm');
    if (adminGalleryForm) {
        adminGalleryForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(adminGalleryForm);

            fetch('/api/admin/gallery/save', {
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
                SwalCustom.fire('Error', 'Image publication failed.', 'error');
            });
        });
    }
});

function deleteGallery(id) {
    SwalCustom.fire({
        title: 'Delete Image',
        text: 'Are you sure you want to delete this media item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/gallery/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('gallery-card-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Failed to remove image.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
