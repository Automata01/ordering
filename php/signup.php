<?php
include "../db/main.php";
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $course = trim($_POST['course'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $role = "admin";

    // Validate inputs
    if (empty($student_id) || empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($course)) {
        echo json_encode(["status" => "error", "message" => "All required fields must be filled."]);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(["status" => "error", "message" => "Passwords do not match."]);
        exit;
    }

    // Check for duplicates
    $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    if ($checkEmail->get_result()->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered."]);
        exit;
    }

    $checkStudent = $conn->prepare("SELECT * FROM users WHERE student_id = ?");
    $checkStudent->bind_param("s", $student_id);
    $checkStudent->execute();
    if ($checkStudent->get_result()->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Student ID already registered."]);
        exit;
    }

      // Handle file upload
    $imagePath = "../uploads/avatar1.png"; // default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = $targetPath;
        }
    }


    // Hash password
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $sql = "INSERT INTO Users (student_id, name, email, password, course, contact, image, role ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $student_id, $name, $email, $hashedPass, $course, $contact, $imagePath, $role,);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Signup successful!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
