<?php
session_start();
include_once 'db_connection.php';

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

$fname = $data['fname'];
$lname = $data['lname'];
$email = $data['email'];
$password = $data['password'];

// Basic validation
if (empty($fname) || empty($lname) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Check if email exists (excluding current user)
$check_email = $conn->prepare("SELECT id FROM acc_users WHERE email = ? AND id != ?");
$check_email->bind_param("si", $email, $_SESSION['id']);
$check_email->execute();
$check_email->store_result();

if ($check_email->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already in use']);
    exit();
}

// Update query
if (!empty($password)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE acc_users SET fname = ?, lname = ?, email = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $fname, $lname, $email, $hashed_password, $_SESSION['id']);
} else {
    $sql = "UPDATE acc_users SET fname = ?, lname = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $fname, $lname, $email, $_SESSION['id']);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating profile']);
}

$stmt->close();
$conn->close();
?>