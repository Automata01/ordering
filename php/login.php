<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include '../db/main.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_number = trim($_POST['student_id'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($student_number) || empty($password)) {
        echo json_encode([
            "status" => "error",
            "message" => "Please fill in all required fields."
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE student_id = ?");
    $stmt->bind_param("s", $student_number);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];

        // Determine redirect location based on role
        $redirect_location = "";
        switch ($user['role']) {
            case 'student':
                $redirect_location = "../ordering_system/main/student/home.php";
                break;
            case 'admin':
                $redirect_location = "../ordering_system/main/admin/dashboard.php";
                break;
            default:
                echo json_encode([
                    "status" => "error",
                    "message" => "Invalid role assigned to user."
                ]);
                exit;
        }

        echo json_encode([
            "status" => "success",
            "message" => "Login successful!",
            "redirect" => $redirect_location
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid student number or password."
        ]);
    }
    exit;
}
