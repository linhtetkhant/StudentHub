<?php
include_once './db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $caption = $_POST['caption'] ?? '';
    $topic = $_POST['topic'] ?? '';
    $content = $_POST['content'] ?? '';
    
    if (empty($id) || empty($caption) || empty($topic) || empty($content)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE post SET caption = ?, p_topic = ?, p_text = ? WHERE id = ?");
    $stmt->bind_param("sssi", $caption, $topic, $content, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?>