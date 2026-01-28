<?php
session_start();
include_once 'db_connection.php';

if (!isset($_SESSION['wrong_pass'])) {
    $_SESSION['wrong_pass'] = 0;
}

$email = $_GET['email'];
$password = $_GET['password'];

$sql = "SELECT * FROM acc_users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Check if suspended
    if ($row['status'] == 'suspended') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Your account is suspended by admin'
        ]);
        exit();
    }

    if (password_verify($password, $row['password'])) {
        $u_id = $row['id'];
        $_SESSION['id'] = $u_id;
        $_SESSION['wrong_pass'] = 0;
        
        // Check if user is admin
        $_SESSION['is_admin'] = $row['is_admin'];
        
        $data = [
            'status' => 'success',
            'message' => 'Login successful',
            'is_admin' => $row['is_admin']
        ];
        echo json_encode($data);
    } else {
        $_SESSION['wrong_pass'] += 1;

        if ($_SESSION['wrong_pass'] >= 3) {
           $data =['status' => 'lock','message' => 'Account locked for 3 minutes'];
           $_SESSION['wrong_pass'] = 0;
           echo json_encode($data);
        }else{
            $data =['status' => 'error','message' => 'Invalid password'];
            echo json_encode($data);
        }
    }
} else {
    $_SESSION['wrong_pass'] += 1;
    if ($_SESSION['wrong_pass'] >= 3) {
        $data =['status' => 'lock','message' => 'Account locked for 3 minutes'];
        $_SESSION['wrong_pass'] = 0;
        echo json_encode($data);
     }else{
        $data =['status' => 'error','message' => 'Email does not exist'];
    echo json_encode($data);
     }
}
?>