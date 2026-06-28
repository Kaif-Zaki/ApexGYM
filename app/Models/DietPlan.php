<?php
namespace App\Models;

class DietPlan extends BaseModel {
    // Get summaries by member
    public function getByMemberId($memberId) {
        return $this->selectAll("SELECT * FROM diet_plans WHERE member_id = :member_id ORDER BY created_at DESC", ['member_id' => $memberId]);
    }

    // Get nutritional meal details
    public function getDetails($planId) {
        return $this->selectAll("SELECT * FROM diet_details WHERE diet_plan_id = :plan_id ORDER BY id ASC", ['plan_id' => $planId]);
    }

    // Save diet plan summary
    public function savePlan($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('diet_plans', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('diet_plans', $data);
        }
    }

    // Add or update meal entry
    public function saveDetail($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('diet_details', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('diet_details', $data);
        }
    }

    // Clear detail records
    public function deleteDetails($planId) {
        return $this->delete('diet_details', 'diet_plan_id = :plan_id', ['plan_id' => $planId]);
    }

    // Remove diet plan
    public function remove($id) {
        $this->deleteDetails($id);
        return $this->delete('diet_plans', 'id = :id', ['id' => $id]);
    }
}
