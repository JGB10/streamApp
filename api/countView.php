<?php
session_start();
if (!isset($_SESSION['user'])) {
    http_response_code(403);
    exit("Login required");
}

$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database connection failed");

$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['video_id'])) {
    $video_id = (int)$_POST['video_id'];

    $exists = $conn->prepare("SELECT id FROM video_views WHERE video_id=? AND user_id=?");
    $exists->bind_param("ii", $video_id, $user_id);
    $exists->execute();
    $result = $exists->get_result();
    if ($result->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO video_views (video_id, user_id, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $video_id, $user_id);
        $stmt->execute();
    }

    $row = $conn->query("SELECT COUNT(*) AS views FROM video_views WHERE video_id=$video_id")->fetch_assoc();
    echo $row['views'];
}
?>
