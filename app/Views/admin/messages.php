<?php
require_once APP_ROOT . '/Views/layout/admin_header.php';
use App\Core\CSRF;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white mb-1"><i class="fa-solid fa-envelope-open text-warning me-2"></i>Contact Messages</h2>
        <p class="text-secondary">Read and manage inquiries sent through the contact form.</p>
    </div>
</div>

<div class="card glass-panel p-4 border-0">
    <h4 class="text-white mb-4">Inbox Messages</h4>
    
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Message Contents</th>
                    <th>Date Received</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">No messages received.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $m): ?>
                        <tr id="message-row-<?= $m['id'] ?>">
                            <td>
                                <div>
                                    <strong class="text-white d-block"><?= $m['name'] ?></strong>
                                    <small class="text-secondary"><?= $m['email'] ?></small>
                                </div>
                            </td>
                            <td><strong><?= $m['subject'] ?: '(No Subject)' ?></strong></td>
                            <td class="text-secondary text-sm" style="max-width: 300px;"><?= nl2br($m['message']) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></td>
                            <td>
                                <?php if ($m['status'] === 'read'): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Unread</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($m['status'] === 'unread'): ?>
                                    <button class="btn btn-outline-info btn-sm me-2" onclick="markMessageRead(<?= $m['id'] ?>)"><i class="fa-solid fa-envelope-open"></i></button>
                                <?php endif; ?>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteMessage(<?= $m['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function markMessageRead(id) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('csrf_token', '<?= CSRF::generate() ?>');

    fetch('/api/admin/message/read', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            SwalCustom.fire('Read', data.message, 'success').then(() => {
                window.location.reload();
            });
        } else {
            SwalCustom.fire('Error', data.message, 'error');
        }
    })
    .catch(err => {
        console.error(err);
        SwalCustom.fire('Error', 'Unable to mark message read.', 'error');
    });
}

function deleteMessage(id) {
    SwalCustom.fire({
        title: 'Delete Message',
        text: 'Are you sure you want to delete this message?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', '<?= CSRF::generate() ?>');

            fetch('/api/admin/message/delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('message-row-' + id).remove();
                    SwalCustom.fire('Deleted', data.message, 'success');
                } else {
                    SwalCustom.fire('Error', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                SwalCustom.fire('Error', 'Unable to delete message.', 'error');
            });
        }
    });
}
</script>

<?php require_once APP_ROOT . '/Views/layout/admin_footer.php'; ?>
