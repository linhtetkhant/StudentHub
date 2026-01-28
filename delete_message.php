<?php
include_once './db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messageId = $_POST['id'];
    
    $sql = "DELETE FROM contact_message WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $messageId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>