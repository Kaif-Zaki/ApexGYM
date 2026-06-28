<?php
namespace App\Models;

class Payment extends BaseModel {
    // Get payments for a single user
    public function getByMemberId($memberId) {
        return $this->selectAll("
            SELECT p.*, mp.name as plan_name
            FROM payments p
            LEFT JOIN membership_plans mp ON p.membership_plan_id = mp.id
            WHERE p.member_id = :member_id
            ORDER BY p.payment_date DESC
        ", ['member_id' => $memberId]);
    }

    // Get all payment records for admin
    public function getAll() {
        return $this->selectAll("
            SELECT p.*, u.name as member_name, u.email as member_email, mp.name as plan_name
            FROM payments p
            INNER JOIN users u ON p.member_id = u.id
            LEFT JOIN membership_plans mp ON p.membership_plan_id = mp.id
            ORDER BY p.payment_date DESC
        ");
    }

    // Insert payment invoice
    public function logPayment($data) {
        return $this->insert('payments', $data);
    }
}
