<?php
namespace App\Config;

require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/Database.php';

use PDO;
use PDOException;

class SetupDatabase {
    public static function build() {
        $db = Database::getInstance()->getConnection();
        
        echo "Initializing SQLite database...\n";
        
        try {
            // Read and run schema.sql
            $schemaFile = dirname(dirname(__DIR__)) . '/database/schema.sql';
            if (file_exists($schemaFile)) {
                $schemaSql = file_get_contents($schemaFile);
                $db->exec($schemaSql);
                echo "Schema loaded successfully.\n";
            } else {
                echo "Error: schema.sql file not found at $schemaFile\n";
                return false;
            }

            // Check if settings or plans are already seeded (prevent duplication)
            $check = $db->query("SELECT COUNT(*) FROM settings")->fetchColumn();
            if ($check == 0) {
                // Read and run seed.sql
                $seedFile = dirname(dirname(__DIR__)) . '/database/seed.sql';
                if (file_exists($seedFile)) {
                    $seedSql = file_get_contents($seedFile);
                    $db->exec($seedSql);
                    echo "Seed data loaded successfully.\n";
                } else {
                    echo "Warning: seed.sql file not found at $seedFile\n";
                }

                // Insert Default Users with Password Hashes
                // 1. Admin
                $adminEmail = $_ENV['ADMIN_EMAIL'] ?? 'admin@gym.com';
                $adminPassword = $_ENV['ADMIN_PASSWORD'] ?? 'admin123';
                $adminPass = password_hash($adminPassword, PASSWORD_BCRYPT);
                $db->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)")
                   ->execute(['Admin System', $adminEmail, $adminPass, 'admin', 'active']);

                // Seed default social and page management settings
                $defaultSettings = [
                    'social_facebook' => 'https://facebook.com',
                    'social_twitter' => 'https://twitter.com',
                    'social_instagram' => 'https://instagram.com',
                    'social_youtube' => 'https://youtube.com',
                    'hero_subtitle' => '2026 NEXT-GEN FITNESS',
                    'hero_title' => 'SHAPE YOUR BODY<br>CRAFT YOUR <span>LEGACY</span>',
                    'hero_desc' => 'Experience glassmorphism aesthetic combined with elite training guides, dynamic metrics logging, and professional coaching staff.',
                    'about_title' => 'ABOUT APEX FITNESS',
                    'about_content' => 'Founded in 2026, Apex Gym was created to revolutionize the modern fitness workspace. We focus on providing high-impact training environments that merge aesthetic dark-neon layouts with premium weightlifting setups.

Whether you are an elite powerlifter aiming to break records, or a beginner looking to improve health and BMI index tracking, our trainers provide the optimal path forward.',
                    'about_points_1' => 'Hammer Strength & Eleiko plate racks.',
                    'about_points_2' => 'One-on-one custom workout & diet programs.'
                ];
                foreach ($defaultSettings as $key => $val) {
                    $db->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)")->execute([$key, $val]);
                }
                
                // 2. Trainer
                $trainerPass = password_hash('trainer123', PASSWORD_BCRYPT);
                $db->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)")
                   ->execute(['Coach Viktor', 'trainer@gym.com', $trainerPass, 'trainer', 'active']);
                $trainerUserId = $db->lastInsertId();

                // Trainer Profile
                $db->prepare("INSERT INTO trainer_profiles (user_id, bio, specialization, experience, phone, avatar, rating) VALUES (?, ?, ?, ?, ?, ?, ?)")
                   ->execute([
                       $trainerUserId,
                       'Former olympic strength coach and athletic director with 15+ years of bodybuilding expertise.',
                       'Bodybuilding & Powerlifting',
                       '12 Years',
                       '+1 (555) 987-6543',
                       'https://images.unsplash.com/photo-1567013127542-490d757e51fc?q=80&w=200&auto=format&fit=crop',
                       4.9
                   ]);

                // Insert standard trainer details to programs
                $db->prepare("INSERT INTO programs (name, description, trainer_id, image_url) VALUES (?, ?, ?, ?)")
                   ->execute([
                       'Hypertrophy Blast',
                       'A high-intensity bodybuilding program focused on mechanical tension and muscle volume growth.',
                       $trainerUserId,
                       'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=600&auto=format&fit=crop'
                   ]);
                $programId = $db->lastInsertId();

                $db->prepare("INSERT INTO schedules (program_id, day_of_week, start_time, end_time, capacity) VALUES (?, ?, ?, ?, ?)")
                   ->execute([$programId, 'Monday', '08:00', '09:30', 15]);
                $db->prepare("INSERT INTO schedules (program_id, day_of_week, start_time, end_time, capacity) VALUES (?, ?, ?, ?, ?)")
                   ->execute([$programId, 'Wednesday', '08:00', '09:30', 15]);

                // 3. Member
                $memberPass = password_hash('member123', PASSWORD_BCRYPT);
                $db->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)")
                   ->execute(['Alex Rivers', 'member@gym.com', $memberPass, 'member', 'active']);
                $memberUserId = $db->lastInsertId();

                // Get Elite Monthly Plan
                $planId = $db->query("SELECT id FROM membership_plans WHERE name = 'Elite Monthly'")->fetchColumn();

                // Member Profile
                $db->prepare("INSERT INTO member_profiles (user_id, phone, dob, gender, address, emergency_contact, fitness_goal, avatar, membership_plan_id, membership_status, membership_expiry) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([
                       $memberUserId,
                       '+1 (555) 234-5678',
                       '1995-04-12',
                       'Male',
                       '12 Core Lane, Gym Town',
                       'Sarah Rivers (+1-555-0909)',
                       'Gain muscle mass and improve endurance',
                       'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?q=80&w=200&auto=format&fit=crop',
                       $planId,
                       'active',
                       date('Y-m-d', strtotime('+30 days'))
                   ]);
                
                // Add workout plan for Alex
                $db->prepare("INSERT INTO workout_plans (member_id, title, description) VALUES (?, ?, ?)")
                   ->execute([$memberUserId, 'Hypertrophy A', 'Muscle mass building schedule. 3 times per week.']);
                $workoutId = $db->lastInsertId();

                $db->prepare("INSERT INTO workout_details (workout_plan_id, day, exercise_name, sets, reps, weight, notes) VALUES (?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$workoutId, 'Monday', 'Incline Dumbbell Press', 4, 10, '30kg', 'Control the eccentric phase']);
                $db->prepare("INSERT INTO workout_details (workout_plan_id, day, exercise_name, sets, reps, weight, notes) VALUES (?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$workoutId, 'Monday', 'Barbell Back Squat', 4, 8, '80kg', 'Full depth focus']);
                
                // Add diet plan for Alex
                $db->prepare("INSERT INTO diet_plans (member_id, title, description) VALUES (?, ?, ?)")
                   ->execute([$memberUserId, 'Bulking 3000 kcal', 'High protein caloric surplus diet.']);
                $dietId = $db->lastInsertId();

                $db->prepare("INSERT INTO diet_details (diet_plan_id, day, meal_time, food_items, calories, protein, carbs, fats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$dietId, 'Monday', 'Breakfast', '4 scrambled eggs, 2 slices of whole wheat toast, 1 banana', 600, 35, 60, 20]);
                $db->prepare("INSERT INTO diet_details (diet_plan_id, day, meal_time, food_items, calories, protein, carbs, fats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$dietId, 'Monday', 'Lunch', '200g grilled chicken breast, 150g brown rice, broccoli', 700, 55, 80, 10]);

                // Add payment history for Alex
                $db->prepare("INSERT INTO payments (member_id, membership_plan_id, amount, payment_method, status, transaction_id) VALUES (?, ?, ?, ?, ?, ?)")
                   ->execute([$memberUserId, $planId, 59.99, 'Credit Card', 'success', 'TXN_APEX_' . time()]);

                // Add initial BMI track for Alex
                $db->prepare("INSERT INTO bmi_tracking (member_id, weight, height, bmi, recorded_at) VALUES (?, ?, ?, ?, ?)")
                   ->execute([$memberUserId, 80.0, 1.8, 24.69, date('Y-m-d')]);

                // Add progress tracking for Alex
                $db->prepare("INSERT INTO progress_tracking (member_id, chest, waist, hips, biceps, thighs, weight, photo_path, recorded_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$memberUserId, 102.5, 84.0, 96.0, 38.0, 56.5, 80.0, '', date('Y-m-d')]);

                // Create a notification
                $db->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)")
                   ->execute([$memberUserId, 'Welcome to Apex Gym!', 'Your Elite Monthly membership is now active. Check out your custom workout plan.']);

                echo "Default users (admin, trainer, member) and initial schedules/profiles created successfully!\n";
            } else {
                echo "Database already contains seed data. Skipping user creation.\n";
            }
            return true;
        } catch (PDOException $e) {
            echo "Database Setup Error: " . $e->getMessage() . "\n";
            return false;
        }
    }
}

// Run from command line if executed directly
if (php_sapi_name() === 'cli') {
    SetupDatabase::build();
}
