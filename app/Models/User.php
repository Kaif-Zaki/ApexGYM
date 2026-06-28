<?php
namespace App\Models;

class User extends BaseModel {
    // Find user by email
    public function findByEmail($email) {
        return $this->selectOne("SELECT * FROM users WHERE email = :email", ['email' => $email]);
    }

    // Find user by ID
    public function findById($id) {
        return $this->selectOne("SELECT * FROM users WHERE id = :id", ['id' => $id]);
    }

    // Get member profile details combined with user account details
    public function getMemberProfile($userId) {
        return $this->selectOne("
            SELECT u.*, mp.phone, mp.dob, mp.gender, mp.address, mp.emergency_contact, 
                   mp.fitness_goal, mp.avatar, mp.membership_plan_id, mp.membership_status, mp.membership_expiry,
                   p.name as plan_name, p.price as plan_price
            FROM users u
            LEFT JOIN member_profiles mp ON u.id = mp.user_id
            LEFT JOIN membership_plans p ON mp.membership_plan_id = p.id
            WHERE u.id = :user_id AND u.role = 'member'
        ", ['user_id' => $userId]);
    }

    // Get trainer profile details
    public function getTrainerProfile($userId) {
        return $this->selectOne("
            SELECT u.*, tp.bio, tp.specialization, tp.experience, tp.phone, tp.avatar, tp.rating
            FROM users u
            LEFT JOIN trainer_profiles tp ON u.id = tp.user_id
            WHERE u.id = :user_id AND u.role = 'trainer'
        ", ['user_id' => $userId]);
    }

    // Register a new member user along with their blank/default member profile
    public function createMember($data) {
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => 'member',
            'status' => 'active'
        ];
        
        $userId = $this->insert('users', $userData);
        
        $profileData = [
            'user_id' => $userId,
            'phone' => $data['phone'] ?? '',
            'dob' => $data['dob'] ?? '',
            'gender' => $data['gender'] ?? '',
            'address' => $data['address'] ?? '',
            'emergency_contact' => $data['emergency_contact'] ?? '',
            'fitness_goal' => $data['fitness_goal'] ?? '',
            'avatar' => $data['avatar'] ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop',
            'membership_plan_id' => $data['membership_plan_id'] ?? null,
            'membership_status' => 'pending',
            'membership_expiry' => null
        ];
        
        $this->insert('member_profiles', $profileData);
        return $userId;
    }

    // Register/create trainer
    public function createTrainer($data) {
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => 'trainer',
            'status' => 'active'
        ];
        
        $userId = $this->insert('users', $userData);
        
        $profileData = [
            'user_id' => $userId,
            'bio' => $data['bio'] ?? '',
            'specialization' => $data['specialization'] ?? '',
            'experience' => $data['experience'] ?? '',
            'phone' => $data['phone'] ?? '',
            'avatar' => $data['avatar'] ?? 'https://images.unsplash.com/photo-1567013127542-490d757e51fc?q=80&w=200&auto=format&fit=crop',
            'rating' => 5.0
        ];
        
        $this->insert('trainer_profiles', $profileData);
        return $userId;
    }

    // Update user profile information
    public function updateMemberProfile($userId, $userData, $profileData) {
        if (!empty($userData)) {
            $this->update('users', $userData, 'id = :id', ['id' => $userId]);
        }
        if (!empty($profileData)) {
            $this->update('member_profiles', $profileData, 'user_id = :user_id', ['user_id' => $userId]);
        }
        return true;
    }

    // Update trainer profile information
    public function updateTrainerProfile($userId, $userData, $profileData) {
        if (!empty($userData)) {
            $this->update('users', $userData, 'id = :id', ['id' => $userId]);
        }
        if (!empty($profileData)) {
            $this->update('trainer_profiles', $profileData, 'user_id = :user_id', ['user_id' => $userId]);
        }
        return true;
    }

    // List all members with profile details
    public function getAllMembers() {
        return $this->selectAll("
            SELECT u.*, mp.phone, mp.dob, mp.gender, mp.address, mp.emergency_contact, 
                   mp.fitness_goal, mp.avatar, mp.membership_plan_id, mp.membership_status, mp.membership_expiry,
                   p.name as plan_name
            FROM users u
            LEFT JOIN member_profiles mp ON u.id = mp.user_id
            LEFT JOIN membership_plans p ON mp.membership_plan_id = p.id
            WHERE u.role = 'member'
            ORDER BY u.created_at DESC
        ");
    }

    // List all trainers
    public function getAllTrainers() {
        return $this->selectAll("
            SELECT u.id, u.name, u.email, u.status, tp.bio, tp.specialization, tp.experience, tp.phone, tp.avatar, tp.rating
            FROM users u
            INNER JOIN trainer_profiles tp ON u.id = tp.user_id
            WHERE u.role = 'trainer'
            ORDER BY u.name ASC
        ");
    }

    // Remove user
    public function remove($id) {
        return $this->delete('users', 'id = :id', ['id' => $id]);
    }
}
