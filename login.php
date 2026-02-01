<?php
session_start();

<<<<<<< HEAD
=======
/* ================= DATABASE ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$msg = "";

<<<<<<< HEAD
=======
/* ================= LOGIN ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user"] = $user;

            if ($user["role"] === "admin") {
                header("Location: admin/dashboard.php");
            } elseif ($user["role"] === "user") {
                header("Location: user/dashboard.php");
            } else {
                header("Location: viewer/dashboard.php");
            }
            exit;
        } else {
            $msg = "❌ Invalid email or password";
        }
    } else {
        $msg = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stream Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
<<<<<<< HEAD

=======
/* ===== RESET ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

<<<<<<< HEAD

=======
/* ===== BACKGROUND IMAGE ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
        linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
        url("assets/bg-stream.jpg") center/cover no-repeat fixed;
}

<<<<<<< HEAD

=======
/* ===== LOGIN CARD ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card{
    width:380px;
    padding:35px 30px;
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(15px);
    border-radius:16px;
    border:1px solid rgba(255,255,255,.25);
    box-shadow:0 30px 80px rgba(0,0,0,.45);
    animation:fadeUp .7s ease;
}

<<<<<<< HEAD

=======
/* ===== ANIMATION ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
@keyframes fadeUp{
    from{opacity:0;transform:translateY(25px)}
    to{opacity:1;transform:translateY(0)}
}

<<<<<<< HEAD
=======
/* ===== TITLE ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card h2{
    text-align:center;
    margin-bottom:25px;
    color:#fff;
    letter-spacing:1px;
}

<<<<<<< HEAD

=======
/* ===== INPUTS ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card input{
    width:100%;
    padding:14px;
    margin-bottom:16px;
    border-radius:10px;
    border:none;
    outline:none;
    font-size:15px;
    background:rgba(255,255,255,.9);
}

<<<<<<< HEAD

=======
/* ===== BUTTON ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:bold;
    color:#fff;
    background:linear-gradient(135deg,#ff4081,#7c4dff);
    cursor:pointer;
    transition:.3s ease;
}

.card button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,.4);
}

<<<<<<< HEAD

=======
/* ===== MESSAGE ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.msg{
    margin-top:14px;
    text-align:center;
    font-size:14px;
    color:#ff5252;
}

<<<<<<< HEAD

=======
/* ===== LINKS ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card p{
    margin-top:22px;
    text-align:center;
    color:#eee;
    font-size:14px;
}

.card a{
    color:#ff80ab;
    font-weight:bold;
    text-decoration:none;
}
.card a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="card">
    <h2>🎬 Stream Login</h2>

    <form method="POST" autocomplete="off">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <p>
        Don’t have an account?
        <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>
