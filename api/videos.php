<?php
session_start();
header("Content-Type: application/json");

<<<<<<< HEAD
=======
/* ===== DATABASE ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) {
    echo json_encode(["error" => "DB error"]);
    exit;
}

<<<<<<< HEAD
=======
/* ===== UPLOAD VIDEO ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_FILES['video'])) {
        echo json_encode(["error" => "No video file"]);
        exit;
    }

    $title = $_POST['title'] ?? '';
    $desc  = $_POST['description'] ?? '';

<<<<<<< HEAD
    
=======
    /* ===== FILE INFO ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    $file      = $_FILES['video'];
    $ext       = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed   = ["mp4", "webm", "ogg"];

    if (!in_array(strtolower($ext), $allowed)) {
        echo json_encode(["error" => "Invalid file type"]);
        exit;
    }

<<<<<<< HEAD
=======
    /* ===== SAVE FILE ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    $newName = uniqid("vid_") . "." . $ext;
    $path    = "../uploads/videos/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        echo json_encode(["error" => "Upload failed"]);
        exit;
    }

<<<<<<< HEAD
=======
    /* ===== SAVE TO DB ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    $stmt = $conn->prepare(
        "INSERT INTO videos (title, description, file_url, status, uploaded_by, created_at)
         VALUES (?, ?, ?, 'pending', 1, NOW())"
    );

<<<<<<< HEAD
    $dbPath = "uploads/videos/" . $newName;
=======
    $dbPath = "uploads/videos/" . $newName; // RELATIVE PATH
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    $stmt->bind_param("sss", $title, $desc, $dbPath);
    $stmt->execute();

    echo json_encode(["success" => true]);
    exit;
}

<<<<<<< HEAD
=======
/* ===== FETCH APPROVED VIDEOS ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$res = $conn->query("SELECT * FROM videos WHERE status='approved'");
$videos = [];

while ($row = $res->fetch_assoc()) {
    $videos[] = $row;
}

echo json_encode($videos);
