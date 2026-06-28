<?php
namespace App\Models;

class Gallery extends BaseModel {
    public function getAll() {
        return $this->selectAll("SELECT * FROM gallery ORDER BY id DESC");
    }

    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('gallery', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('gallery', $data);
        }
    }

    public function remove($id) {
        return $this->delete('gallery', 'id = :id', ['id' => $id]);
    }
}
