<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\CSRF;
use App\Models\ContactMessage;
use App\Models\BmiTrack;
use App\Models\User;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Plan;
use App\Models\Trainer;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Notification;
use App\Models\WorkoutPlan;
use App\Models\DietPlan;
use App\Models\BaseModel;

class AjaxController extends Controller {

    // 1. Contact Form Submit
    public function handleContact() {
        CSRF::verifyPost();
        
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            return $this->json(['success' => false, 'message' => 'Please fill in name, email, and message.'], 400);
        }

        $msgModel = new ContactMessage();
        $msgModel->save([
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
            'status' => 'unread'
        ]);

        return $this->json(['success' => true, 'message' => 'Your message has been sent successfully. We will contact you soon.']);
    }

    // 2. BMI calculation
    public function calculateBmi() {
        $weight = floatval($_POST['weight'] ?? 0);
        $height = floatval($_POST['height'] ?? 0); // in cm or m
        $unit = sanitize($_POST['unit'] ?? 'metric'); // metric (kg/cm) or imperial (lbs/inches)

        if ($weight <= 0 || $height <= 0) {
            return $this->json(['success' => false, 'message' => 'Please provide valid positive values.'], 400);
        }

        $bmi = 0;
        if ($unit === 'metric') {
            $heightMeters = $height / 100;
            $bmi = $weight / ($heightMeters * $heightMeters);
        } else {
            $bmi = ($weight / ($height * $height)) * 703;
        }

        $bmi = round($bmi, 2);

        // Determine status
        $status = 'Normal';
        $color = '#00f0ff';
        if ($bmi < 18.5) {
            $status = 'Underweight';
            $color = '#ffc107';
        } elseif ($bmi >= 25 && $bmi < 29.9) {
            $status = 'Overweight';
            $color = '#ff6b00';
        } elseif ($bmi >= 29.9) {
            $status = 'Obese';
            $color = '#dc3545';
        }

        return $this->json([
            'success' => true,
            'bmi' => $bmi,
            'status' => $status,
            'color' => $color
        ]);
    }

    // 3. Member Update Profile
    public function updateProfile() {
        Session::requireRole('member');
        CSRF::verifyPost();
        
        $userId = Session::getUserId();
        
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $dob = sanitize($_POST['dob'] ?? '');
        $gender = sanitize($_POST['gender'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $emergency_contact = sanitize($_POST['emergency_contact'] ?? '');
        $fitness_goal = sanitize($_POST['fitness_goal'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name)) {
            return $this->json(['success' => false, 'message' => 'Name cannot be empty.'], 400);
        }

        $userModel = new User();
        
        $userData = ['name' => $name];
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $profileData = [
            'phone' => $phone,
            'dob' => $dob,
            'gender' => $gender,
            'address' => $address,
            'emergency_contact' => $emergency_contact,
            'fitness_goal' => $fitness_goal
        ];

        // Handle Avatar Upload if any
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_ROOT . '/assets/avatars/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $filename)) {
                $profileData['avatar'] = '/assets/avatars/' . $filename;
            }
        }

        $userModel->updateMemberProfile($userId, $userData, $profileData);
        
        // Update Session name just in case
        $_SESSION['user_name'] = $name;

        return $this->json(['success' => true, 'message' => 'Profile updated successfully!']);
    }

    // 4. Log Progress measurements
    public function logProgress() {
        Session::requireRole('member');
        CSRF::verifyPost();

        $userId = Session::getUserId();
        $weight = floatval($_POST['weight'] ?? 0);
        $chest = floatval($_POST['chest'] ?? 0);
        $waist = floatval($_POST['waist'] ?? 0);
        $hips = floatval($_POST['hips'] ?? 0);
        $biceps = floatval($_POST['biceps'] ?? 0);
        $thighs = floatval($_POST['thighs'] ?? 0);

        if ($weight <= 0) {
            return $this->json(['success' => false, 'message' => 'Please provide a valid weight.'], 400);
        }

        $bmiModel = new BmiTrack();
        
        // Handle optional photo
        $photoPath = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_ROOT . '/assets/progress/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = 'progress_' . $userId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                $photoPath = '/assets/progress/' . $filename;
            }
        }

        $bmiModel->logProgress([
            'member_id' => $userId,
            'chest' => $chest ?: null,
            'waist' => $waist ?: null,
            'hips' => $hips ?: null,
            'biceps' => $biceps ?: null,
            'thighs' => $thighs ?: null,
            'weight' => $weight,
            'photo_path' => $photoPath,
            'recorded_at' => date('Y-m-d')
        ]);

        return $this->json(['success' => true, 'message' => 'Progress metrics recorded. Keep pushing!']);
    }

    // 5. Log BMI index
    public function logBmi() {
        Session::requireRole('member');
        CSRF::verifyPost();

        $userId = Session::getUserId();
        $weight = floatval($_POST['weight'] ?? 0);
        $height = floatval($_POST['height'] ?? 0); // in meters, e.g. 1.8

        if ($weight <= 0 || $height <= 0) {
            return $this->json(['success' => false, 'message' => 'Invalid measurements.'], 400);
        }

        $bmi = $weight / ($height * $height);
        $bmi = round($bmi, 2);

        $bmiModel = new BmiTrack();
        $bmiModel->logBmi([
            'member_id' => $userId,
            'weight' => $weight,
            'height' => $height,
            'bmi' => $bmi,
            'recorded_at' => date('Y-m-d')
        ]);

        return $this->json(['success' => true, 'bmi' => $bmi, 'message' => 'BMI tracking recorded successfully!']);
    }

    // 6. Buy Membership Plan (Simulated Checkout)
    public function buyPlan() {
        Session::requireRole('member');
        CSRF::verifyPost();

        $userId = Session::getUserId();
        $planId = intval($_POST['plan_id'] ?? 0);
        $paymentMethod = sanitize($_POST['payment_method'] ?? 'Credit Card');

        if (!$planId) {
            return $this->json(['success' => false, 'message' => 'Please select a membership package.'], 400);
        }

        $planModel = new Plan();
        $plan = $planModel->getById($planId);
        if (!$plan) {
            return $this->json(['success' => false, 'message' => 'Selected plan does not exist.'], 404);
        }

        // 1. Log Payment Transaction
        $paymentModel = new Payment();
        $paymentModel->logPayment([
            'member_id' => $userId,
            'membership_plan_id' => $planId,
            'amount' => $plan['price'],
            'payment_method' => $paymentMethod,
            'status' => 'success',
            'transaction_id' => 'TXN_APEX_' . time()
        ]);

        // 2. Update Member Profile membership details
        $expiryDate = date('Y-m-d', strtotime('+' . $plan['duration_months'] . ' months'));
        $userModel = new User();
        $userModel->updateMemberProfile($userId, [], [
            'membership_plan_id' => $planId,
            'membership_status' => 'active',
            'membership_expiry' => $expiryDate
        ]);

        // 3. Create Notification
        $notifModel = new Notification();
        $notifModel->add($userId, 'Plan Upgraded', "You successfully subscribed to '{$plan['name']}'. Plan valid until {$expiryDate}.");

        return $this->json(['success' => true, 'message' => 'Subscription completed! Welcome to ' . $plan['name'] . '.']);
    }

    // 7. Member Check-in
    public function checkIn() {
        Session::requireRole('member');
        CSRF::verifyPost();

        $userId = Session::getUserId();
        $attendanceModel = new Attendance();
        
        $today = $attendanceModel->getTodayStatus($userId);
        if ($today && $today['status'] === 'checked_in') {
            return $this->json(['success' => false, 'message' => 'You are already checked in for today.'], 400);
        }

        $attendanceModel->checkIn($userId);
        return $this->json(['success' => true, 'message' => 'Check-in recorded! Welcome to the gym floor.']);
    }

    // 8. Member Check-out
    public function checkOut() {
        Session::requireRole('member');
        CSRF::verifyPost();

        $userId = Session::getUserId();
        $attendanceModel = new Attendance();

        $today = $attendanceModel->getTodayStatus($userId);
        if (!$today || $today['status'] !== 'checked_in') {
            return $this->json(['success' => false, 'message' => 'You are not checked in.'], 400);
        }

        $attendanceModel->checkOut($today['id']);
        return $this->json(['success' => true, 'message' => 'Check-out recorded. Have a great recovery rest!']);
    }

    // ==========================================
    // ADMIN DASHBOARD CRUD ACTIONS
    // ==========================================

    // 9. Admin Save Member
    public function adminSaveMember() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $dob = sanitize($_POST['dob'] ?? '');
        $gender = sanitize($_POST['gender'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $fitness_goal = sanitize($_POST['fitness_goal'] ?? '');
        $planId = intval($_POST['membership_plan_id'] ?? 0);
        $status = sanitize($_POST['status'] ?? 'active');
        $expiry = sanitize($_POST['membership_expiry'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email)) {
            return $this->json(['success' => false, 'message' => 'Name and Email are required fields.'], 400);
        }

        $userModel = new User();

        if ($id > 0) {
            // Check if email is already taken by another user
            $existing = $userModel->findByEmail($email);
            if ($existing && intval($existing['id']) !== $id) {
                return $this->json(['success' => false, 'message' => 'Email already registered to another account.'], 400);
            }

            // Update
            $userData = ['name' => $name, 'email' => $email, 'status' => $status];
            if (!empty($password)) {
                $userData['password'] = password_hash($password, PASSWORD_BCRYPT);
            }

            $profileData = [
                'phone' => $phone,
                'dob' => $dob,
                'gender' => $gender,
                'address' => $address,
                'fitness_goal' => $fitness_goal,
                'membership_plan_id' => $planId ?: null,
                'membership_expiry' => $expiry ?: null
            ];
            
            if ($planId > 0 && empty($expiry)) {
                $planModel = new Plan();
                $plan = $planModel->getById($planId);
                if ($plan) {
                    $profileData['membership_expiry'] = date('Y-m-d', strtotime('+' . $plan['duration_months'] . ' months'));
                    $profileData['membership_status'] = 'active';
                }
            }

            $userModel->updateMemberProfile($id, $userData, $profileData);
            return $this->json(['success' => true, 'message' => 'Member details updated successfully.']);
        } else {
            // Insert
            if (empty($password)) {
                return $this->json(['success' => false, 'message' => 'Password is required for new accounts.'], 400);
            }
            $existing = $userModel->findByEmail($email);
            if ($existing) {
                return $this->json(['success' => false, 'message' => 'Email is already taken.'], 400);
            }

            $userModel->createMember([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'dob' => $dob,
                'gender' => $gender,
                'address' => $address,
                'fitness_goal' => $fitness_goal,
                'password' => $password,
                'membership_plan_id' => $planId ?: null
            ]);
            return $this->json(['success' => true, 'message' => 'Member registered successfully.']);
        }
    }

    // 10. Admin Delete Member
    public function adminDeleteMember() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $userModel = new User();
        $userModel->remove($id);
        return $this->json(['success' => true, 'message' => 'User deleted successfully.']);
    }

    // 11. Admin Save Trainer
    public function adminSaveTrainer() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $bio = sanitize($_POST['bio'] ?? '');
        $specialization = sanitize($_POST['specialization'] ?? '');
        $experience = sanitize($_POST['experience'] ?? '');
        $status = sanitize($_POST['status'] ?? 'active');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email)) {
            return $this->json(['success' => false, 'message' => 'Name and Email are required fields.'], 400);
        }

        $userModel = new User();

        if ($id > 0) {
            // Check if email is already taken by another user
            $existing = $userModel->findByEmail($email);
            if ($existing && intval($existing['id']) !== $id) {
                return $this->json(['success' => false, 'message' => 'Email already registered to another account.'], 400);
            }

            $userData = ['name' => $name, 'email' => $email, 'status' => $status];
            if (!empty($password)) {
                $userData['password'] = password_hash($password, PASSWORD_BCRYPT);
            }
            $profileData = [
                'phone' => $phone,
                'bio' => $bio,
                'specialization' => $specialization,
                'experience' => $experience
            ];
            
            // Handle avatar
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_ROOT . '/assets/trainers/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $filename = 'trainer_' . $id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $filename)) {
                    $profileData['avatar'] = '/assets/trainers/' . $filename;
                }
            }

            $userModel->updateTrainerProfile($id, $userData, $profileData);
            return $this->json(['success' => true, 'message' => 'Trainer updated successfully.']);
        } else {
            if (empty($password)) {
                return $this->json(['success' => false, 'message' => 'Password is required for new trainer.'], 400);
            }
            $existing = $userModel->findByEmail($email);
            if ($existing) {
                return $this->json(['success' => false, 'message' => 'Email already registered.'], 400);
            }

            $avatarPath = null;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = PUBLIC_ROOT . '/assets/trainers/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $filename = 'trainer_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $filename)) {
                    $avatarPath = '/assets/trainers/' . $filename;
                }
            }

            $trainerData = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'bio' => $bio,
                'specialization' => $specialization,
                'experience' => $experience,
                'password' => $password
            ];
            if ($avatarPath) {
                $trainerData['avatar'] = $avatarPath;
            }

            $userModel->createTrainer($trainerData);
            return $this->json(['success' => true, 'message' => 'Trainer profile added successfully.']);
        }
    }

    // 12. Admin Delete Trainer
    public function adminDeleteTrainer() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $userModel = new User();
        $userModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Trainer deleted successfully.']);
    }

    // 13. Admin Save Plan
    public function adminSavePlan() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $duration = intval($_POST['duration_months'] ?? 1);
        $features = sanitize($_POST['features'] ?? ''); // comma-separated

        if (empty($name) || $price <= 0) {
            return $this->json(['success' => false, 'message' => 'Valid Name and Price are required.'], 400);
        }

        $planModel = new Plan();
        $planModel->save([
            'id' => $id ?: null,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'duration_months' => $duration,
            'features' => $features
        ]);

        return $this->json(['success' => true, 'message' => 'Membership plan saved.']);
    }

    // 14. Admin Delete Plan
    public function adminDeletePlan() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $planModel = new Plan();
        $planModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Plan deleted successfully.']);
    }

    // 15. Admin Manual Log Attendance
    public function adminSaveAttendance() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $userId = intval($_POST['user_id'] ?? 0);
        $checkIn = sanitize($_POST['check_in'] ?? '');
        $checkOut = sanitize($_POST['check_out'] ?? '');

        if (!$userId || empty($checkIn)) {
            return $this->json(['success' => false, 'message' => 'Member Selection and Check-in Time are required.'], 400);
        }

        $attModel = new Attendance();
        $attModel->addLog([
            'user_id' => $userId,
            'check_in' => $checkIn,
            'check_out' => $checkOut ?: null,
            'status' => $checkOut ? 'checked_out' : 'checked_in'
        ]);

        return $this->json(['success' => true, 'message' => 'Manual attendance record logged.']);
    }

    // 16. Admin Save Blog
    public function adminSaveBlog() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $title = sanitize($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $status = sanitize($_POST['status'] ?? 'published');

        if (empty($title) || empty($content)) {
            return $this->json(['success' => false, 'message' => 'Title and Content are required.'], 400);
        }

        // Generate Slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $blogData = [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'status' => $status
        ];

        if ($id > 0) {
            $blogData['id'] = $id;
        }

        // Handle Image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_ROOT . '/assets/blog/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'blog_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $blogData['image_url'] = '/assets/blog/' . $filename;
            }
        }

        $blogModel = new Blog();
        
        try {
            $blogModel->save($blogData);
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000 || strpos($e->getMessage(), 'UNIQUE') !== false) {
                // Slug conflict
                $blogData['slug'] .= '-' . rand(10, 99);
                $blogModel->save($blogData);
            } else {
                throw $e;
            }
        }

        return $this->json(['success' => true, 'message' => 'Blog article saved successfully.']);
    }

    // 17. Admin Delete Blog
    public function adminDeleteBlog() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $blogModel = new Blog();
        $blogModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Blog deleted.']);
    }

    // 18. Admin Save Gallery Photo
    public function adminSaveGallery() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $title = sanitize($_POST['title'] ?? 'Gym Facilities');
        $category = sanitize($_POST['category'] ?? 'Facilities');

        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return $this->json(['success' => false, 'message' => 'Please upload a photo.'], 400);
        }

        $uploadDir = PUBLIC_ROOT . '/assets/gallery/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = 'gallery_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
            $galleryModel = new Gallery();
            $galleryModel->save([
                'title' => $title,
                'image_url' => '/assets/gallery/' . $filename,
                'category' => $category
            ]);
            return $this->json(['success' => true, 'message' => 'Image added to gallery.']);
        }

        return $this->json(['success' => false, 'message' => 'Failed to write uploaded image.'], 500);
    }

    // 19. Admin Delete Gallery Image
    public function adminDeleteGallery() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $galleryModel = new Gallery();
        $galleryModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Image removed from gallery.']);
    }

    // 20. Admin Moderate Testimonials
    public function adminTestimonialStatus() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $status = sanitize($_POST['status'] ?? 'pending');

        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $testimonialModel = new Testimonial();
        $testimonialModel->setStatus($id, $status);
        return $this->json(['success' => true, 'message' => 'Testimonial status updated.']);
    }

    // 21. Admin Delete Testimonial
    public function adminDeleteTestimonial() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $testimonialModel = new Testimonial();
        $testimonialModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Testimonial deleted.']);
    }

    // 22. Admin Read Message
    public function adminReadMessage() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $msgModel = new ContactMessage();
        $msgModel->markRead($id);
        return $this->json(['success' => true, 'message' => 'Message marked as read.']);
    }

    // 23. Admin Delete Message
    public function adminDeleteMessage() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid ID.'], 400);
        }

        $msgModel = new ContactMessage();
        $msgModel->remove($id);
        return $this->json(['success' => true, 'message' => 'Message deleted.']);
    }

    // 24. Admin Save Settings
    public function adminSaveSettings() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $db = new BaseModel();

        foreach ($_POST as $key => $value) {
            if ($key === 'csrf_token') continue;
            
            $sanitizedKey = sanitize($key);
            $trimmedVal = trim($value);

            // Execute raw INSERT OR REPLACE on settings table to preserve dynamic structure/HTML tags
            $db->query("INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)", [$sanitizedKey, $trimmedVal]);
        }

        return $this->json(['success' => true, 'message' => 'Settings saved successfully.']);
    }

    // 25. Admin Assign workout or diet plan to member
    public function adminAssignPlans() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $memberId = intval($_POST['member_id'] ?? 0);
        $type = sanitize($_POST['type'] ?? ''); // 'workout' or 'diet'
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');

        if (!$memberId || empty($type) || empty($title)) {
            return $this->json(['success' => false, 'message' => 'Missing parameter inputs.'], 400);
        }

        if ($type === 'workout') {
            $workoutModel = new WorkoutPlan();
            $planId = $workoutModel->savePlan([
                'member_id' => $memberId,
                'title' => $title,
                'description' => $description
            ]);

            // Save demo details
            $workoutModel->saveDetail([
                'workout_plan_id' => $planId,
                'day' => 'Monday',
                'exercise_name' => 'Bench Press',
                'sets' => 4,
                'reps' => 10,
                'weight' => '60kg',
                'notes' => 'Warm up properly'
            ]);
        } else {
            $dietModel = new DietPlan();
            $planId = $dietModel->savePlan([
                'member_id' => $memberId,
                'title' => $title,
                'description' => $description
            ]);

            // Save demo meal details
            $dietModel->saveDetail([
                'diet_plan_id' => $planId,
                'day' => 'Monday',
                'meal_time' => 'Breakfast',
                'food_items' => 'Oatmeal & Protein Shake',
                'calories' => 500,
                'protein' => 40,
                'carbs' => 60,
                'fats' => 10
            ]);
        }

        // Notify member
        $notifModel = new Notification();
        $notifModel->add($memberId, 'New Plan Assigned', "An administrator has uploaded a new custom " . $type . " plan for you: '{$title}'.");

        return $this->json(['success' => true, 'message' => 'Custom plan assigned and member notified!']);
    }

    // 26. Admin Send Notification directly
    public function adminSendNotification() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $userId = intval($_POST['user_id'] ?? 0);
        $title = sanitize($_POST['title'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (!$userId || empty($title) || empty($message)) {
            return $this->json(['success' => false, 'message' => 'All fields are required.'], 400);
        }

        $notifModel = new Notification();
        $notifModel->add($userId, $title, $message);

        return $this->json(['success' => true, 'message' => 'Notification alert sent to member!']);
    }

    // 27. Admin Save Fitness Program Card (with image upload)
    public function adminSaveProgram() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $trainerId = intval($_POST['trainer_id'] ?? 0);

        if (empty($name) || empty($description) || !$trainerId) {
            return $this->json(['success' => false, 'message' => 'Please fill in all program fields.'], 400);
        }

        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = PUBLIC_ROOT . '/assets/programs/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'program_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $imagePath = '/assets/programs/' . $filename;
            }
        }

        if ($id == 0 && !$imagePath) {
            return $this->json(['success' => false, 'message' => 'Please upload a card image banner.'], 400);
        }

        $trainerModel = new \App\Models\Trainer();

        if ($id > 0) {
            $programData = [
                'name' => $name,
                'description' => $description,
                'trainer_id' => $trainerId
            ];
            if ($imagePath) {
                $programData['image_url'] = $imagePath;
            }
            $trainerModel->updateProgram($id, $programData);
            return $this->json(['success' => true, 'message' => 'Program card updated successfully.']);
        } else {
            $trainerModel->addProgram([
                'name' => $name,
                'description' => $description,
                'trainer_id' => $trainerId,
                'image_url' => $imagePath
            ]);
            return $this->json(['success' => true, 'message' => 'Program card created successfully.']);
        }
    }

    // 28. Admin Delete Program
    public function adminDeleteProgram() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid program ID.'], 400);
        }

        $trainerModel = new \App\Models\Trainer();
        $trainerModel->deleteProgram($id);
        return $this->json(['success' => true, 'message' => 'Program category removed successfully.']);
    }

    // 29. Admin Save Class Schedule Slot
    public function adminSaveSchedule() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $programId = intval($_POST['program_id'] ?? 0);
        $dayOfWeek = sanitize($_POST['day_of_week'] ?? 'Monday');
        $startTime = sanitize($_POST['start_time'] ?? '');
        $endTime = sanitize($_POST['end_time'] ?? '');
        $capacity = intval($_POST['capacity'] ?? 15);

        if (!$programId || empty($startTime) || empty($endTime)) {
            return $this->json(['success' => false, 'message' => 'Please input all class timings.'], 400);
        }

        $trainerModel = new \App\Models\Trainer();
        $trainerModel->addSchedule([
            'program_id' => $programId,
            'day_of_week' => $dayOfWeek,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'capacity' => $capacity
        ]);

        return $this->json(['success' => true, 'message' => 'Class schedule timing slot added.']);
    }

    // 30. Admin Delete Schedule Slot
    public function adminDeleteSchedule() {
        Session::requireRole('admin');
        CSRF::verifyPost();

        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            return $this->json(['success' => false, 'message' => 'Invalid schedule ID.'], 400);
        }

        $trainerModel = new \App\Models\Trainer();
        $trainerModel->deleteSchedule($id);
        return $this->json(['success' => true, 'message' => 'Timetable slot deleted.']);
    }
}
