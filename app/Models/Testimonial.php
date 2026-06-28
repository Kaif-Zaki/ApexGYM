<?php
namespace App\Models;

class Testimonial extends BaseModel {
    public function getAll($status = null) {
        if ($status) {
            return $this->selectAll("SELECT * FROM testimonials WHERE status = :status ORDER BY id DESC", ['status' => $status]);
        }
        return $this->selectAll("SELECT * FROM testimonials ORDER BY id DESC");
    }

    public function save($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('testimonials', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('testimonials', $data);
        }
    }

    public function setStatus($id, $status) {
        return $this->update('testimonials', ['status' => $status], 'id = :id', ['id' => $id]);
    }

    public function remove($id) {
        return $this->delete('testimonials', 'id = :id', ['id' => $id]);
    }
}
