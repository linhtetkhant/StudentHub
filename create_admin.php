<?php
include_once 'db_connection.php';

$data = json_decode(file_get_contents('php://input'), true);

$fname = $data['fname'];
$lname = $data['lname'];
$email = $data['email'];
$password = $data['password'];

// Basic validation
if (empty($fname) || empty($lname) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Check if email exists
$check_email = $conn->prepare("SELECT id FROM acc_users WHERE email = ?");
$check_email->bind_param("s", $email);
$check_email->execute();
$check_email->store_result();

if ($check_email->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already in use']);
    exit();
}

// Create admin
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO acc_users (fname, lname, email, password, is_admin, status) VALUES (?, ?, ?, ?, 1, 'active')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $fname, $lname, $email, $hashed_password);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Admin created successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error creating admin']);
}

$stmt->close();
$conn->close();
?>