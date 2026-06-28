<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Plan;
use App\Models\Trainer;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Testimonial;

class HomeController extends Controller {
    public function index() {
        $planModel = new Plan();
        $trainerModel = new Trainer();
        $blogModel = new Blog();
        $testimonialModel = new Testimonial();
        $galleryModel = new Gallery();

        $data = [
            'plans' => $planModel->getAll(),
            'trainers' => $trainerModel->getAll(),
            'programs' => $trainerModel->getPrograms(),
            'schedules' => $trainerModel->getSchedules(),
            'gallery' => $galleryModel->getAll(),
            'blogs' => array_slice($blogModel->getAll('published'), 0, 3),
            'testimonials' => $testimonialModel->getAll('approved'),
            'page_title' => 'Apex Gym - Ultra Modern Fitness Center'
        ];
        $this->view('public/home', $data);
    }

    public function about() {
        $this->view('public/about', ['page_title' => 'About Us - Apex Gym']);
    }

    public function plans() {
        $planModel = new Plan();
        $this->view('public/plans', [
            'plans' => $planModel->getAll(),
            'page_title' => 'Membership Plans - Apex Gym'
        ]);
    }

    public function trainers() {
        $trainerModel = new Trainer();
        $this->view('public/trainers', [
            'trainers' => $trainerModel->getAll(),
            'page_title' => 'Professional Coaches - Apex Gym'
        ]);
    }

    public function programs() {
        $trainerModel = new Trainer();
        $this->view('public/programs', [
            'programs' => $trainerModel->getPrograms(),
            'page_title' => 'Fitness Programs - Apex Gym'
        ]);
    }

    public function schedule() {
        $trainerModel = new Trainer();
        $this->view('public/schedule', [
            'schedules' => $trainerModel->getSchedules(),
            'page_title' => 'Class Schedules - Apex Gym'
        ]);
    }

    public function gallery() {
        $galleryModel = new Gallery();
        $this->view('public/gallery', [
            'gallery' => $galleryModel->getAll(),
            'page_title' => 'Media Gallery - Apex Gym'
        ]);
    }

    public function testimonials() {
        $testimonialModel = new Testimonial();
        $this->view('public/testimonials', [
            'testimonials' => $testimonialModel->getAll('approved'),
            'page_title' => 'Client Testimonials - Apex Gym'
        ]);
    }

    public function bmi() {
        $this->view('public/bmi', ['page_title' => 'BMI Tracker Calculator - Apex Gym']);
    }

    public function nutrition() {
        $this->view('public/nutrition', ['page_title' => 'Nutrition & Diet Guidelines - Apex Gym']);
    }

    public function blog() {
        $blogModel = new Blog();
        $this->view('public/blog', [
            'blogs' => $blogModel->getAll('published'),
            'page_title' => 'Fitness & Health Blog - Apex Gym'
        ]);
    }

    public function blogSingle($slug) {
        $blogModel = new Blog();
        $blog = $blogModel->getBySlug($slug);
        if (!$blog) {
            http_response_code(404);
            $this->view('public/404');
            return;
        }
        $this->view('public/blog-single', [
            'blog' => $blog,
            'page_title' => $blog['title'] . ' - Apex Gym'
        ]);
    }

    public function faq() {
        $this->view('public/faq', ['page_title' => 'Frequently Asked Questions - Apex Gym']);
    }

    public function contact() {
        $this->view('public/contact', ['page_title' => 'Get in Touch - Apex Gym']);
    }
}
