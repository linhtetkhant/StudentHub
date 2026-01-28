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

    $stmt = $conn->prepare("SELECT au_id FROM post WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();

    if (!$post || ($post['au_id'] != $_SESSION['id'] && $_SESSION['is_admin'] != 1)) {
        echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
        exit;
    }
        
    // First delete all replies for this post
    $conn->query("DELETE FROM reply WHERE post_id = $id");
    
    // Then delete the post
    $stmt = $conn->prepare("DELETE FROM post WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Post deleted successfully'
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