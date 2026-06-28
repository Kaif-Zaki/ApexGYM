<?php
namespace App\Models;

class Attendance extends BaseModel {
    // Get check-in status for user today
    public function getTodayStatus($userId) {
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd = date('Y-m-d 23:59:59');
        return $this->selectOne("
            SELECT * FROM attendance 
            WHERE user_id = :user_id AND check_in BETWEEN :start AND :end
            ORDER BY id DESC LIMIT 1
        ", ['user_id' => $userId, 'start' => $todayStart, 'end' => $todayEnd]);
    }

    // Check in member
    public function checkIn($userId) {
        $data = [
            'user_id' => $userId,
            'check_in' => date('Y-m-d H:i:s'),
            'status' => 'checked_in'
        ];
        return $this->insert('attendance', $data);
    }

    // Check out member
    public function checkOut($attendanceId) {
        $data = [
            'check_out' => date('Y-m-d H:i:s'),
            'status' => 'checked_out'
        ];
        return $this->update('attendance', $data, 'id = :id', ['id' => $attendanceId]);
    }

    // Get attendance history for single user
    public function getUserHistory($userId) {
        return $this->selectAll("SELECT * FROM attendance WHERE user_id = :user_id ORDER BY check_in DESC", ['user_id' => $userId]);
    }

    // Get all attendance logs for admin panel
    public function getAllLogs() {
        return $this->selectAll("
            SELECT a.*, u.name, u.email
            FROM attendance a
            INNER JOIN users u ON a.user_id = u.id
            ORDER BY a.check_in DESC
        ");
    }

    // Direct insert check-in log for admin edits
    public function addLog($data) {
        return $this->insert('attendance', $data);
    }
}
