<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;
use App\Models\WorkoutPlan;
use App\Models\DietPlan;
use App\Models\Attendance;
use App\Models\BmiTrack;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Plan;

class DashboardController extends Controller {
    private $userId;
    private $userModel;

    public function __construct() {
        Session::requireRole('member');
        $this->userId = Session::getUserId();
        $this->userModel = new User();
    }

    // Member main dashboard landing
    public function index() {
        $attendanceModel = new Attendance();
        $notificationModel = new Notification();
        $bmiModel = new BmiTrack();

        $profile = $this->userModel->getMemberProfile($this->userId);
        $todayAttendance = $attendanceModel->getTodayStatus($this->userId);
        
        $bmiHistory = $bmiModel->getBmiHistory($this->userId);
        $latestBmi = !empty($bmiHistory) ? $bmiHistory[0] : null;

        $progressHistory = $bmiModel->getProgressHistory($this->userId);
        $latestProgress = !empty($progressHistory) ? $progressHistory[0] : null;

        $unreadNotifications = $notificationModel->getUnreadCount($this->userId);

        $data = [
            'profile' => $profile,
            'today_attendance' => $todayAttendance,
            'latest_bmi' => $latestBmi,
            'latest_progress' => $latestProgress,
            'unread_notifications_count' => $unreadNotifications,
            'page_title' => 'Member Dashboard - Apex Gym'
        ];

        $this->view('member/dashboard', $data);
    }

    // Profile editor
    public function profile() {
        $profile = $this->userModel->getMemberProfile($this->userId);
        $this->view('member/profile', [
            'profile' => $profile,
            'page_title' => 'My Profile - Apex Gym'
        ]);
    }

    // Membership plans and status
    public function membership() {
        $profile = $this->userModel->getMemberProfile($this->userId);
        $planModel = new Plan();
        $paymentModel = new Payment();

        $this->view('member/membership', [
            'profile' => $profile,
            'plans' => $planModel->getAll(),
            'payments' => $paymentModel->getByMemberId($this->userId),
            'page_title' => 'Membership Status - Apex Gym'
        ]);
    }

    // Personal Workouts
    public function workouts() {
        $workoutModel = new WorkoutPlan();
        $plans = $workoutModel->getByMemberId($this->userId);
        
        // Match exercises
        $workoutPlansData = [];
        foreach ($plans as $p) {
            $workoutPlansData[] = [
                'plan' => $p,
                'details' => $workoutModel->getDetails($p['id'])
            ];
        }

        $this->view('member/workouts', [
            'workout_plans' => $workoutPlansData,
            'page_title' => 'My Workout Plans - Apex Gym'
        ]);
    }

    // Personal Diet Charts
    public function diets() {
        $dietModel = new DietPlan();
        $plans = $dietModel->getByMemberId($this->userId);

        $dietPlansData = [];
        foreach ($plans as $p) {
            $dietPlansData[] = [
                'plan' => $p,
                'details' => $dietModel->getDetails($p['id'])
            ];
        }

        $this->view('member/diets', [
            'diet_plans' => $dietPlansData,
            'page_title' => 'My Diet Plans - Apex Gym'
        ]);
    }

    // Attendance Log
    public function attendance() {
        $attendanceModel = new Attendance();
        $todayAttendance = $attendanceModel->getTodayStatus($this->userId);

        $this->view('member/attendance', [
            'history' => $attendanceModel->getUserHistory($this->userId),
            'today_attendance' => $todayAttendance,
            'page_title' => 'Attendance Tracker - Apex Gym'
        ]);
    }

    // BMI Log Tracker
    public function bmi() {
        $bmiModel = new BmiTrack();
        $this->view('member/bmi', [
            'history' => $bmiModel->getBmiHistory($this->userId),
            'page_title' => 'BMI Tracker - Apex Gym'
        ]);
    }

    // Metric measurements
    public function progress() {
        $bmiModel = new BmiTrack();
        $this->view('member/progress', [
            'history' => $bmiModel->getProgressHistory($this->userId),
            'page_title' => 'Body Measurements Progress - Apex Gym'
        ]);
    }

    // Alerts Center
    public function notifications() {
        $notificationModel = new Notification();
        $notifications = $notificationModel->getByUserId($this->userId);

        // Mark all as read upon loading page
        foreach ($notifications as $n) {
            if ($n['is_read'] == 0) {
                $notificationModel->markRead($n['id']);
            }
        }

        $this->view('member/notifications', [
            'notifications' => $notifications,
            'page_title' => 'My Notifications - Apex Gym'
        ]);
    }

    // Invoices list
    public function payments() {
        $paymentModel = new Payment();
        $this->view('member/payments', [
            'payments' => $paymentModel->getByMemberId($this->userId),
            'page_title' => 'Billing & Payments - Apex Gym'
        ]);
    }
}
