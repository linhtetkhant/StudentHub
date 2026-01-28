<?php
session_start();
include_once './db_connection.php';

$caption = $_POST['caption'];
$p_topic = $_POST['p_topic'];
$p_text = $_POST['p_text'];
$user_id = $_SESSION['id'];

$sql = "INSERT INTO post (caption, p_topic, p_text, au_id) VALUES ('$caption', '$p_topic', '$p_text', '$user_id')";

if ($conn->query($sql) === TRUE) {
    header("Location: ./mypost.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>