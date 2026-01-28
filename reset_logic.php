<?php
session_start();

include_once './db_connection.php';

$email = $_SESSION['reset_email'];
$password = $_GET['password'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE acc_users SET password = '$hashed_password' WHERE email = '$email'";

if ($conn->query($sql) === TRUE) {
    unset($_SESSION['reset_email']);
    $data =['status' => 'success','message' => 'Password reset successfully'];
    echo json_encode($data);
} else {
    $data =['status' => 'error','message' => 'Password reset failed'];
    echo json_encode($data);
}
?>