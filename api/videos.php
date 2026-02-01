<?php
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) {
    echo json_encode(["error" => "DB error"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_FILES['video'])) {
        echo json_encode(["error" => "No video file"]);
        exit;
    }

    $title = $_POST['title'] ?? '';
    $desc  = $_POST['description'] ?? '';

    
    $file      = $_FILES['video'];
    $ext       = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed   = ["mp4", "webm", "ogg"];

    if (!in_array(strtolower($ext), $allowed)) {
        echo json_encode(["error" => "Invalid file type"]);
        exit;
    }

    $newName = uniqid("vid_") . "." . $ext;
    $path    = "../uploads/videos/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        echo json_encode(["error" => "Upload failed"]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO videos (title, description, file_url, status, uploaded_by, created_at)
         VALUES (?, ?, ?, 'pending', 1, NOW())"
    );

    $dbPath = "uploads/videos/" . $newName;
    $stmt->bind_param("sss", $title, $desc, $dbPath);
    $stmt->execute();

    echo json_encode(["success" => true]);
    exit;
}

$res = $conn->query("SELECT * FROM videos WHERE status='approved'");
$videos = [];

while ($row = $res->fetch_assoc()) {
    $videos[] = $row;
}

echo json_encode($videos);
