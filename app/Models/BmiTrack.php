<?php
namespace App\Models;

class BmiTrack extends BaseModel {
    // Get BMI index records
    public function getBmiHistory($memberId) {
        return $this->selectAll("SELECT * FROM bmi_tracking WHERE member_id = :member_id ORDER BY recorded_at DESC", ['member_id' => $memberId]);
    }

    // Add BMI index entry
    public function logBmi($data) {
        return $this->insert('bmi_tracking', $data);
    }

    // Get body dimensions measurements progress logs
    public function getProgressHistory($memberId) {
        return $this->selectAll("SELECT * FROM progress_tracking WHERE member_id = :member_id ORDER BY recorded_at DESC", ['member_id' => $memberId]);
    }

    // Add progress measurements details
    public function logProgress($data) {
        return $this->insert('progress_tracking', $data);
    }
}
