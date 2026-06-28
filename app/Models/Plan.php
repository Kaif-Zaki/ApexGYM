<?php
namespace App\Models;

class Plan extends BaseModel {
    public function getAll() {
        return $this->selectAll("SELECT * FROM membership_plans ORDER BY price ASC");
    }

    public function getById($id) {
        return $this->selectOne("SELECT * FROM membership_plans WHERE id = :id", ['id' => $id]);
    }

    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('membership_plans', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('membership_plans', $data);
        }
    }

    public function remove($id) {
        return $this->delete('membership_plans', 'id = :id', ['id' => $id]);
    }
}
