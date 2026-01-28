<?php
session_start();

include_once './db_connection.php';
$fname = $_GET['fname'];
$lname = $_GET['lname'];
$email = $_GET['email'];
$password = $_GET['password'];
$password = password_hash($password, PASSWORD_DEFAULT);

$_SESSION['email'] = $email;

//check if email exisit
$sql = "SELECT * FROM acc_users WHERE email = '$email'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $data =['status' => 'error','message' => 'Email already exist'];
    echo json_encode($data);
    exit();
}

$sql = "INSERT INTO acc_users (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";
if ($conn->query($sql) === TRUE) {
    $data =['status' => 'success','message' => 'New record created successfully'];
    echo json_encode($data);
} else {
    $data =['status' => 'error','message' => 'Error: ' . $sql . '<br>' . $conn->error];
    echo json_encode($data);
}
?>