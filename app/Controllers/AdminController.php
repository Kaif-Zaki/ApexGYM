<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;
use App\Models\Plan;
use App\Models\Trainer;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\BaseModel; // for running custom summaries

class AdminController extends Controller {
    public function __construct() {
        Session::requireRole('admin');
    }

    // Main analytical summary
    public function index() {
        $db = new BaseModel(); // access database helper directly
        $userModel = new User();
        $paymentModel = new Payment();
        $messageModel = new ContactMessage();
        $attendanceModel = new Attendance();

        // Analytical counters
        $memberCount = count($userModel->getAllMembers());
        $trainerCount = count($userModel->getAllTrainers());
        $paymentTotal = $db->selectOne("SELECT SUM(amount) as total FROM payments WHERE status = 'success'")['total'] ?? 0;
        $unreadMessages = $db->selectOne("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'")['count'] ?? 0;

        // Recent listings
        $recentPayments = array_slice($paymentModel->getAll(), 0, 5);
        $recentAttendance = array_slice($attendanceModel->getAllLogs(), 0, 5);

        // Chart Data helper: monthly payments aggregate
        $monthlyEarnings = $db->selectAll("
            SELECT strftime('%Y-%m', payment_date) as month, SUM(amount) as earnings 
            FROM payments 
            WHERE status = 'success'
            GROUP BY month 
            ORDER BY month DESC 
            LIMIT 6
        ");

        $data = [
            'member_count' => $memberCount,
            'trainer_count' => $trainerCount,
            'total_earnings' => $paymentTotal,
            'unread_messages' => $unreadMessages,
            'recent_payments' => $recentPayments,
            'recent_attendance' => $recentAttendance,
            'monthly_earnings' => array_reverse($monthlyEarnings),
            'page_title' => 'Admin Panel Analytics - Apex Gym'
        ];

        $this->view('admin/dashboard', $data);
    }

    // Members list and add modal values
    public function members() {
        $userModel = new User();
        $planModel = new Plan();
        
        $this->view('admin/members', [
            'members' => $userModel->getAllMembers(),
            'plans' => $planModel->getAll(),
            'page_title' => 'Member Management - Apex Gym'
        ]);
    }

    // Trainer list
    public function trainers() {
        $userModel = new User();
        $this->view('admin/trainers', [
            'trainers' => $userModel->getAllTrainers(),
            'page_title' => 'Trainer Management - Apex Gym'
        ]);
    }

    // Plans list
    public function plans() {
        $planModel = new Plan();
        $this->view('admin/plans', [
            'plans' => $planModel->getAll(),
            'page_title' => 'Membership Plans - Apex Gym'
        ]);
    }

    // Attendance logs
    public function attendance() {
        $attendanceModel = new Attendance();
        $userModel = new User();
        $this->view('admin/attendance', [
            'logs' => $attendanceModel->getAllLogs(),
            'members' => $userModel->getAllMembers(),
            'page_title' => 'Attendance Management - Apex Gym'
        ]);
    }

    // Payments billing logs
    public function payments() {
        $paymentModel = new Payment();
        $this->view('admin/payments', [
            'payments' => $paymentModel->getAll(),
            'page_title' => 'Payment Records - Apex Gym'
        ]);
    }

    // Blog administration list
    public function blog() {
        $blogModel = new Blog();
        $this->view('admin/blog', [
            'blogs' => $blogModel->getAll(),
            'page_title' => 'Blog Management - Apex Gym'
        ]);
    }

    // Gallery images
    public function gallery() {
        $galleryModel = new Gallery();
        $this->view('admin/gallery', [
            'gallery' => $galleryModel->getAll(),
            'page_title' => 'Gallery Management - Apex Gym'
        ]);
    }

    // Testimonial entries status modification
    public function testimonials() {
        $testimonialModel = new Testimonial();
        $this->view('admin/testimonials', [
            'testimonials' => $testimonialModel->getAll(),
            'page_title' => 'Testimonials Moderation - Apex Gym'
        ]);
    }

    // Contact form inbox
    public function messages() {
        $messageModel = new ContactMessage();
        $this->view('admin/messages', [
            'messages' => $messageModel->getAll(),
            'page_title' => 'Inbox Messages - Apex Gym'
        ]);
    }

    // Analytics reports
    public function reports() {
        $db = new BaseModel();
        
        $planPopularity = $db->selectAll("
            SELECT p.name, COUNT(mp.id) as registrations
            FROM membership_plans p
            LEFT JOIN member_profiles mp ON p.id = mp.membership_plan_id
            GROUP BY p.name
        ");

        $attendanceByDay = $db->selectAll("
            SELECT strftime('%w', check_in) as weekday, COUNT(*) as logs
            FROM attendance
            GROUP BY weekday
            ORDER BY weekday ASC
        ");

        $this->view('admin/reports', [
            'plans_popularity' => $planPopularity,
            'attendance_by_day' => $attendanceByDay,
            'page_title' => 'Gym Reports & Logs - Apex Gym'
        ]);
    }

    // Broadcasting system
    public function notifications() {
        $userModel = new User();
        $this->view('admin/notifications', [
            'members' => $userModel->getAllMembers(),
            'page_title' => 'Broadcast Notifications - Apex Gym'
        ]);
    }

    // Settings modifications
    public function settings() {
        $db = new BaseModel();
        $settingsRaw = $db->selectAll("SELECT * FROM settings");
        
        $settings = [];
        foreach ($settingsRaw as $s) {
            $settings[$s['key']] = $s['value'];
        }

        $this->view('admin/settings', [
            'settings' => $settings,
            'page_title' => 'System Settings - Apex Gym'
        ]);
    }

    // Programs & Schedules manager dashboard page view
    public function programs() {
        $trainerModel = new \App\Models\Trainer();
        $userModel = new \App\Models\User();
        
        $this->view('admin/programs', [
            'programs' => $trainerModel->getPrograms(),
            'schedules' => $trainerModel->getSchedules(),
            'trainers' => $userModel->getAllTrainers(),
            'page_title' => 'Programs & Schedules - Apex Gym'
        ]);
    }
}
