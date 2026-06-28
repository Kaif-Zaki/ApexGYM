<?php
namespace App\Models;

class WorkoutPlan extends BaseModel {
    // Get summary of plans by member
    public function getByMemberId($memberId) {
        return $this->selectAll("SELECT * FROM workout_plans WHERE member_id = :member_id ORDER BY created_at DESC", ['member_id' => $memberId]);
    }

    // Get details of a plan
    public function getDetails($planId) {
        return $this->selectAll("SELECT * FROM workout_details WHERE workout_plan_id = :plan_id ORDER BY id ASC", ['plan_id' => $planId]);
    }

    // Save plan summary
    public function savePlan($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('workout_plans', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('workout_plans', $data);
        }
    }

    // Save exercise entry
    public function saveDetail($data) {
        if (isset($data['id']) && !empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->update('workout_details', $data, 'id = :id', ['id' => $id]);
            return $id;
        } else {
            return $this->insert('workout_details', $data);
        }
    }

    // Delete exercise details by plan
    public function deleteDetails($planId) {
        return $this->delete('workout_details', 'workout_plan_id = :plan_id', ['plan_id' => $planId]);
    }

    // Delete complete plan
    public function remove($id) {
        $this->deleteDetails($id);
        return $this->delete('workout_plans', 'id = :id', ['id' => $id]);
    }
}
