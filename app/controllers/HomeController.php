<?php
namespace App\Controllers;

use App\Models\Student;

class HomeController {
    public function index() {
        global $pdo; // this gives you access to the PDO from config.php

        $studentModel = new Student($pdo);
        $students = $studentModel->getAll();

        // make sure to pass $students into the view context
        require __DIR__ . '/../views/home.php';
    }
}
