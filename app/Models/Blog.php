<?php
namespace App\Models;

class Blog extends BaseModel {
    public function getAll($status = null) {
        if ($status) {
            return $this->selectAll("SELECT * FROM blogs WHERE status = :status ORDER BY created_at DESC", ['status' => $status]);
        }
        return $this->selectAll("SELECT * FROM blogs ORDER BY created_at DESC");
    }

    public function getBySlug($slug) {
        return $this->selectOne("SELECT * FROM blogs WHERE slug = :slug", ['slug' => $slug]);
    }

    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('blogs', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('blogs', $data);
        }
    }

    public function remove($id) {
        return $this->delete('blogs', 'id = :id', ['id' => $id]);
    }
}
