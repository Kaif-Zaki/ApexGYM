<?php
namespace App\Models;

class ContactMessage extends BaseModel {
    public function getAll() {
        return $this->selectAll("SELECT * FROM contact_messages ORDER BY created_at DESC");
    }

    public function save($data) {
        return $this->insert('contact_messages', $data);
    }

    public function markRead($id) {
        return $this->update('contact_messages', ['status' => 'read'], 'id = :id', ['id' => $id]);
    }

    public function remove($id) {
        return $this->delete('contact_messages', 'id = :id', ['id' => $id]);
    }
}
