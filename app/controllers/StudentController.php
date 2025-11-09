<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController {
    public function index() {
        // list students - example placeholder
        include __DIR__ . '/../views/layouts/header.php';
        include __DIR__ . '/../views/students/index.php';
        include __DIR__ . '/../views/layouts/footer.php';
    }

    public function view($id = null) {
        if (!$id) {
            http_response_code(400);
            echo 'Student ID required';
            return;
        }
        $student = Student::findById($id);
        if (!$student) {
            http_response_code(404);
            echo 'Student not found';
            return;
        }
        include __DIR__ . '/../views/layouts/header.php';
        include __DIR__ . '/../views/students/view.php';
        include __DIR__ . '/../views/layouts/footer.php';
    }
}
?>