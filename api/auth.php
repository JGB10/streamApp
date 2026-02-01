<?php
<<<<<<< HEAD
header("Content-Type: application/json");
include "db.php";


$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);


if ($action === "register") {

    if (
        empty($data['name']) ||
        empty($data['email']) ||
        empty($data['password']) ||
        empty($data['role'])
    ) {
        echo json_encode([
            "success" => false,
            "message" => "All fields are required"
        ]);
        exit;
    }

    $name  = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $role  = $conn->real_escape_string($data['role']);
    $pass  = password_hash($data['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo json_encode([
            "success" => false,
            "message" => "Email already exists"
        ]);
        exit;
    }

   
    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$pass', '$role')";

    if ($conn->query($sql)) {
        echo json_encode([
            "success" => true,
            "message" => "Registration successful"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Registration failed"
        ]);
    }

    exit;
}

if ($action === "login") {

    if (empty($data['email']) || empty($data['password'])) {
        echo json_encode([
            "success" => false,
            "message" => "Email and password required"
        ]);
        exit;
    }

    $email = $conn->real_escape_string($data['email']);
    $pass  = $data['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($res->num_rows === 0) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid email or password"
        ]);
        exit;
    }

    $user = $res->fetch_assoc();

    if (!password_verify($pass, $user['password'])) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid email or password"
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "user" => [
            "id"    => $user['id'],
            "name"  => $user['name'],
            "email" => $user['email'],
            "role"  => $user['role']
        ]
    ]);
    exit;
}

echo json_encode([
    "success" => false,
    "message" => "Invalid action"
]);
=======
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if ($_GET['action'] === 'register') {

    $name  = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $pass  = password_hash($data['password'], PASSWORD_DEFAULT);
    $role  = $conn->real_escape_string($data['role']);

    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo json_encode(["success"=>false,"message"=>"Email already exists"]);
        exit;
    }

    // Insert user
    $sql = "INSERT INTO users (name,email,password,role)
            VALUES ('$name','$email','$pass','$role')";

    if ($conn->query($sql)) {
        echo json_encode(["success"=>true]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Registration failed"]);
    }
}
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
