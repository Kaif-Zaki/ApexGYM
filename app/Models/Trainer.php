<?php
namespace App\Models;

class Trainer extends BaseModel {
    // Get all trainers
    public function getAll() {
        return $this->selectAll("
            SELECT u.id, u.name, u.email, tp.bio, tp.specialization, tp.experience, tp.phone, tp.avatar, tp.rating
            FROM users u
            INNER JOIN trainer_profiles tp ON u.id = tp.user_id
            WHERE u.role = 'trainer' AND u.status = 'active'
        ");
    }

    // Get all fitness programs with trainer details
    public function getPrograms() {
        return $this->selectAll("
            SELECT p.*, u.name as trainer_name, tp.avatar as trainer_avatar, tp.specialization
            FROM programs p
            LEFT JOIN users u ON p.trainer_id = u.id
            LEFT JOIN trainer_profiles tp ON u.id = tp.user_id
            ORDER BY p.id DESC
        ");
    }

    // Get complete class schedules
    public function getSchedules() {
        return $this->selectAll("
            SELECT s.*, p.name as program_name, p.description as program_description, 
                   u.name as trainer_name, tp.avatar as trainer_avatar
            FROM schedules s
            INNER JOIN programs p ON s.program_id = p.id
            LEFT JOIN users u ON p.trainer_id = u.id
            LEFT JOIN trainer_profiles tp ON u.id = tp.user_id
            ORDER BY 
                CASE s.day_of_week
                    WHEN 'Monday' THEN 1
                    WHEN 'Tuesday' THEN 2
                    WHEN 'Wednesday' THEN 3
                    WHEN 'Thursday' THEN 4
                    WHEN 'Friday' THEN 5
                    WHEN 'Saturday' THEN 6
                    WHEN 'Sunday' THEN 7
                END, s.start_time ASC
        ");
    }

    // Add fitness program
    public function addProgram($data) {
        return $this->insert('programs', $data);
    }

    // Delete program
    public function deleteProgram($id) {
        return $this->delete('programs', 'id = :id', ['id' => $id]);
    }

    // Update program details
    public function updateProgram($id, $data) {
        return $this->update('programs', $data, 'id = :id', ['id' => $id]);
    }

    // Add schedule class
    public function addSchedule($data) {
        return $this->insert('schedules', $data);
    }

    // Remove schedule class
    public function deleteSchedule($id) {
        return $this->delete('schedules', 'id = :id', ['id' => $id]);
    }
}
