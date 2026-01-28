<?php
include_once './db_connection.php';

$reply = trim($_GET['reply'] ?? '');
$post_id = intval($_GET['post_id'] ?? 0);
$user_id = intval($_GET['user_id'] ?? 0);

if ($reply === '' || $post_id === 0 || $user_id === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid input."]);
    exit();
}

// Check if user already replied
$sql = "SELECT * FROM reply WHERE post_id = '$post_id' AND user_id = '$user_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "You have already replied on this post."]);
    exit();
}

// Insert new reply
$sql = "INSERT INTO reply (re_text, post_id, user_id, replied_at) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $reply, $post_id, $user_id);

if ($stmt->execute()) {
    // Fetch user info
    $userQuery = $conn->prepare("SELECT fname, lname FROM acc_users WHERE id = ?");
    $userQuery->bind_param("i", $user_id);
    $userQuery->execute();
    $userResult = $userQuery->get_result();
    $user = $userResult->fetch_assoc();

    echo json_encode([
        "status" => "success",
        "message" => "reply added successfully.",
        "reply" => htmlspecialchars($reply),
        "fname" => $user['fname'],
        "lname" => $user['lname'],
        "date" => date('d/m/y')
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to insert reply."]);
}
?>
