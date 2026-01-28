<?php
include_once "./db_connection.php";

// Get user ID from request and force it to be an integer
$userId = (int)$_POST['user_id']; 

// 1. Delete replies to the user's posts
$conn->query("DELETE r FROM reply r 
              JOIN post p ON r.post_id = p.id 
              WHERE p.au_id = $userId");

// 2. Delete replies by the user
$conn->query("DELETE FROM reply WHERE user_id = $userId");

// 3. Delete the user's posts
$conn->query("DELETE FROM post WHERE au_id = $userId");

// 4. Delete the user account
$result = $conn->query("DELETE FROM acc_users WHERE id = $userId");

// 5. Destroy all sessions for this user
$sessionFiles = glob(session_save_path().'/sess_*');
foreach($sessionFiles as $file) {
    $content = file_get_contents($file);
    if(strpos($content, '"id";i:'.$userId) !== false) {
        unlink($file); // Delete session file
    }
}

// Return success/failure
if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Deletion failed']);
}

$conn->close();


?>