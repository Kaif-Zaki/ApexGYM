<?php
namespace App\Core;

class App {
    protected $router;

    public function __construct() {
        // Load configurations
        require_once dirname(__DIR__) . '/Config/Config.php';
        
        // Instantiate the router
        $this->router = new Router();
        
        // Define routes
        $this->registerRoutes();
    }

    public function run() {
        $this->router->dispatch();
    }

    private function registerRoutes() {
        // Public routes
        $this->router->get('/', 'HomeController@index');
        $this->router->get('/about', 'HomeController@about');
        $this->router->get('/plans', 'HomeController@plans');
        $this->router->get('/trainers', 'HomeController@trainers');
        $this->router->get('/programs', 'HomeController@programs');
        $this->router->get('/schedule', 'HomeController@schedule');
        $this->router->get('/gallery', 'HomeController@gallery');
        $this->router->get('/testimonials', 'HomeController@testimonials');
        $this->router->get('/bmi', 'HomeController@bmi');
        $this->router->get('/nutrition', 'HomeController@nutrition');
        $this->router->get('/blog', 'HomeController@blog');
        $this->router->get('/blog/{slug}', 'HomeController@blogSingle');
        $this->router->get('/faq', 'HomeController@faq');
        $this->router->get('/contact', 'HomeController@contact');
        
        // Authentication routes
        $this->router->get('/login', 'AuthController@showLogin');
        $this->router->post('/login', 'AuthController@login');
        $this->router->get('/register', 'AuthController@showRegister');
        $this->router->post('/register', 'AuthController@register');
        $this->router->get('/logout', 'AuthController@logout');

        // Member dashboard routes
        $this->router->get('/dashboard', 'DashboardController@index');
        $this->router->get('/dashboard/profile', 'DashboardController@profile');
        $this->router->get('/dashboard/membership', 'DashboardController@membership');
        $this->router->get('/dashboard/workouts', 'DashboardController@workouts');
        $this->router->get('/dashboard/diets', 'DashboardController@diets');
        $this->router->get('/dashboard/attendance', 'DashboardController@attendance');
        $this->router->get('/dashboard/bmi', 'DashboardController@bmi');
        $this->router->get('/dashboard/progress', 'DashboardController@progress');
        $this->router->get('/dashboard/notifications', 'DashboardController@notifications');
        $this->router->get('/dashboard/payments', 'DashboardController@payments');

        // Admin dashboard routes
        $this->router->get('/admin/dashboard', 'AdminController@index');
        $this->router->get('/admin/members', 'AdminController@members');
        $this->router->get('/admin/trainers', 'AdminController@trainers');
        $this->router->get('/admin/plans', 'AdminController@plans');
        $this->router->get('/admin/attendance', 'AdminController@attendance');
        $this->router->get('/admin/payments', 'AdminController@payments');
        $this->router->get('/admin/blog', 'AdminController@blog');
        $this->router->get('/admin/gallery', 'AdminController@gallery');
        $this->router->get('/admin/testimonials', 'AdminController@testimonials');
        $this->router->get('/admin/messages', 'AdminController@messages');
        $this->router->get('/admin/reports', 'AdminController@reports');
        $this->router->get('/admin/notifications', 'AdminController@notifications');
        $this->router->get('/admin/settings', 'AdminController@settings');
        $this->router->get('/admin/programs', 'AdminController@programs');

        // AJAX / API endpoints
        $this->router->post('/api/contact', 'AjaxController@handleContact');
        $this->router->post('/api/bmi/calculate', 'AjaxController@calculateBmi');
        $this->router->post('/api/member/update-profile', 'AjaxController@updateProfile');
        $this->router->post('/api/member/log-progress', 'AjaxController@logProgress');
        $this->router->post('/api/member/log-bmi', 'AjaxController@logBmi');
        $this->router->post('/api/member/buy-plan', 'AjaxController@buyPlan');
        $this->router->post('/api/member/check-in', 'AjaxController@checkIn');
        $this->router->post('/api/member/check-out', 'AjaxController@checkOut');
        
        $this->router->post('/api/admin/member/save', 'AjaxController@adminSaveMember');
        $this->router->post('/api/admin/member/delete', 'AjaxController@adminDeleteMember');
        $this->router->post('/api/admin/trainer/save', 'AjaxController@adminSaveTrainer');
        $this->router->post('/api/admin/trainer/delete', 'AjaxController@adminDeleteTrainer');
        $this->router->post('/api/admin/plan/save', 'AjaxController@adminSavePlan');
        $this->router->post('/api/admin/plan/delete', 'AjaxController@adminDeletePlan');
        $this->router->post('/api/admin/attendance/save', 'AjaxController@adminSaveAttendance');
        
        $this->router->post('/api/admin/program/save', 'AjaxController@adminSaveProgram');
        $this->router->post('/api/admin/program/delete', 'AjaxController@adminDeleteProgram');
        $this->router->post('/api/admin/schedule/save', 'AjaxController@adminSaveSchedule');
        $this->router->post('/api/admin/schedule/delete', 'AjaxController@adminDeleteSchedule');

        $this->router->post('/api/admin/blog/save', 'AjaxController@adminSaveBlog');
        $this->router->post('/api/admin/blog/delete', 'AjaxController@adminDeleteBlog');
        $this->router->post('/api/admin/gallery/save', 'AjaxController@adminSaveGallery');
        $this->router->post('/api/admin/gallery/delete', 'AjaxController@adminDeleteGallery');
        $this->router->post('/api/admin/testimonial/status', 'AjaxController@adminTestimonialStatus');
        $this->router->post('/api/admin/testimonial/delete', 'AjaxController@adminDeleteTestimonial');
        $this->router->post('/api/admin/notification/send', 'AjaxController@adminSendNotification');
        $this->router->post('/api/admin/message/read', 'AjaxController@adminReadMessage');
        $this->router->post('/api/admin/message/delete', 'AjaxController@adminDeleteMessage');
        $this->router->post('/api/admin/settings/save', 'AjaxController@adminSaveSettings');
        $this->router->post('/api/admin/assign-plans', 'AjaxController@adminAssignPlans');
    }
}
