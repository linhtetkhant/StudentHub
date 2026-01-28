<?php
session_start();
include_once './db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    
    if (!isset($_SESSION['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
        exit;
    }

    $stmt = $conn->prepare("SELECT user_id, post_id FROM reply WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $reply = $result->fetch_assoc();

    // Allow if: user owns reply OR user owns post OR is admin
    $postOwner = $conn->query("SELECT au_id FROM post WHERE id = {$reply['post_id']}")->fetch_assoc()['au_id'];
    $authorized = ($reply['user_id'] == $_SESSION['id']) || 
                ($postOwner == $_SESSION['id']) || 
                ($_SESSION['is_admin'] == 1);

    if (!$reply || !$authorized) {
        echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM reply WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    // In delete_post.php (update the success response)
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Reply deleted successfully'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . $conn->error
        ]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?>