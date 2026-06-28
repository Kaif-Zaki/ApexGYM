<?php
namespace App\Core;

class Controller {
    // Render a view file
    protected function view($view, $data = []) {
        // Automatically inject settings if not already provided
        if (!isset($data['settings'])) {
            try {
                $db = new \App\Models\BaseModel();
                $settingsRaw = $db->selectAll("SELECT * FROM settings");
                $settings = [];
                foreach ($settingsRaw as $s) {
                    $settings[$s['key']] = $s['value'];
                }
                $data['settings'] = $settings;
            } catch (\Exception $e) {
                $data['settings'] = [];
            }
        }

        // Extract variables to access them in view files
        extract($data);

        $viewFile = APP_ROOT . '/Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View file '{$view}.php' does not exist in standard view folders.");
        }
    }

    // Output JSON response (for AJAX calls)
    protected function json($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }
}
