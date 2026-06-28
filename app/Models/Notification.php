<?php
namespace App\Models;

class Notification extends BaseModel {
    public function getByUserId($userId) {
        return $this->selectAll("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC", ['user_id' => $userId]);
    }

    public function getUnreadCount($userId) {
        return $this->selectOne("SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0", ['user_id' => $userId])['count'] ?? 0;
    }

    public function add($userId, $title, $message) {
        $data = [
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'is_read' => 0
        ];
        return $this->insert('notifications', $data);
    }

    public function markRead($id) {
        return $this->update('notifications', ['is_read' => 1], 'id = :id', ['id' => $id]);
    }

    public function remove($id) {
        return $this->delete('notifications', 'id = :id', ['id' => $id]);
    }
}
