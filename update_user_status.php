<?php
header('Content-Type: application/json');
include_once "./db_connection.php";

$data = json_decode(file_get_contents('php://input'), true);
$userId = (int)$data['user_id'];
$status = in_array($data['status'], ['active', 'suspended']) ? $data['status'] : 'active';

$stmt = $conn->prepare("UPDATE acc_users SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}

$stmt->close();
$conn->close();
?>