<?php

session_start();

include_once './db_connection.php';

$fname = $_GET['fname'];
$lname = $_GET['lname'];
$email = $_GET['email'];

$sql = "SELECT id FROM acc_users WHERE fname= '$fname' AND lname= '$lname' AND email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['reset_email'] = $email;
    $data =['status' => 'success','message' => 'User Verified'];
    echo json_encode($data);
} else {
    $data =['status' => 'error','message' => 'No matching user found'];
    echo json_encode($data);
}
?>