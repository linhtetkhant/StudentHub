<?php
include_once './db_connection.php';

$fname = $_GET['fname'];
$lname = $_GET['lname'];
$email = $_GET['email'];
$message = $_GET['message'];

$sql = "INSERT INTO contact_message (fname, lname, email, message) VALUES ('$fname', '$lname', '$email', '$message')";
if ($conn->query($sql) === TRUE) {
    $data =['status' => 'success','message' => 'Message sent successfully'];
    echo json_encode($data);
} else {
    $data =['status' => 'error','message' => 'Message not sent: '];
    echo json_encode($data);
}

?>