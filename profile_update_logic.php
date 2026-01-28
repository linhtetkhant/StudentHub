<?php

// Start session
session_start();


// Database connection
include_once './db_connection.php';

// Get form data
$fname = $_GET['fname'];
$lname = $_GET['lname'];
$email = $_GET['email'];
$password = $_GET['password'];
$npassword = $_GET['npassword'];

// Get the user ID from the session
$user_id = $_SESSION['id'];

$sql = "SELECT * FROM acc_users WHERE id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    if (password_verify($password, $row['password'])) {
        if (!empty($npassword)) {
            $hashed_password = password_hash($npassword, PASSWORD_DEFAULT);
            $sql = "UPDATE acc_users SET fname='$fname', lname='$lname', email='$email', password='$hashed_password' WHERE id=$user_id";
        } else {
            $sql = "UPDATE acc_users SET fname='$fname', lname='$lname', email='$email' WHERE id=$user_id";
        }

        if ($conn->query($sql) === TRUE) {
            $data = ['status' => 'success', 'message' => 'Profile updated successfully'];
            echo json_encode($data);
        } else {
            $data  = ['status' => 'error', 'message' => 'Update failed' ];
            echo json_encode($data);
        }
    } else {
        $data = ['status' => 'error', 'message' => 'Invalid current password'];
        echo json_encode($data);
    }
} else {
    $data = ['status' => 'error', 'message' => 'User not found'];
    echo json_encode($data);
}

?>