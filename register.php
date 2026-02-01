<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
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
    font-family:"Segoe UI", Arial, sans-serif;
}

<<<<<<< HEAD

=======
/* ===== BACKGROUND (SAME AS LOGIN) ===== */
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
/* ===== CARD ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card{
    width:400px;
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
/* ===== INPUTS & SELECT ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card input,
.card select{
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
#msg{
    margin-top:14px;
    text-align:center;
    font-size:14px;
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
    <h2>✨ Create Account</h2>

    <input type="text" id="name" placeholder="Full Name" required>
    <input type="email" id="email" placeholder="Email address" required>
    <input type="password" id="password" placeholder="Password" required>

    <select id="role">
        <option value="viewer">Viewer</option>
        <option value="user">Content Creator</option>
    </select>

    <button type="button" onclick="register()">Register</button>

    <div id="msg"></div>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

<script>
async function register() {
    const fullname = document.getElementById("name").value.trim();
    const email    = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const role     = document.getElementById("role").value;
    const msg      = document.getElementById("msg");

    msg.style.color = "#fff";
    msg.innerHTML = "⏳ Creating account...";

    let res = await fetch("api/auth.php?action=register", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({
            name: fullname,
            email: email,
            password: password,
            role: role
        })
    });

    let data = await res.json();

    if (data.success) {
        msg.style.color = "#69f0ae";
        msg.innerHTML = "✔ Registration successful";
        setTimeout(() => location.href = "login.php", 1500);
    } else {
        msg.style.color = "#ff5252";
        msg.innerHTML = data.message || "Registration failed";
    }
}
</script>

</body>
</html>
