<?php
session_start();

<<<<<<< HEAD

=======
// 🔒 Protect page
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>YouStream – Viewer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="../assets/js/app.js"></script>

<style>
*{box-sizing:border-box;margin:0;padding:0}

body{
    font-family:Arial,Helvetica,sans-serif;
    background:#f4f4f4;
}

<<<<<<< HEAD

=======
/* ===== HEADER ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 24px;
    background:#fff;
    border-bottom:1px solid #ddd;
    position:sticky;
    top:0;
    z-index:100;
}
.logo{
    font-size:22px;
    font-weight:bold;
    color:#ff0000;
}
.logout{
    background:#ff0000;
    color:#fff;
    border:none;
    padding:8px 14px;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
}
.logout:hover{background:#d60000}

<<<<<<< HEAD
=======
/* ===== GRID ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.container{padding:20px}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
}

<<<<<<< HEAD

=======
/* ===== CARD ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.card{
    background:#fff;
    padding:10px;
    border-radius:10px;
    cursor:pointer;
    box-shadow:0 3px 8px rgba(0,0,0,.08);
    transition:transform .2s;
}
.card:hover{transform:translateY(-5px)}
.thumb{
    height:150px;
    background:#000;
    border-radius:8px;
    position:relative;
}
.thumb::after{
    content:"▶";
    color:white;
    font-size:42px;
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
}
.title{margin-top:8px;font-weight:bold}
.desc{font-size:13px;color:#666}

<<<<<<< HEAD

=======
/* ===== MODAL ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.85);
    z-index:999;
    align-items:center;
    justify-content:center;
}
.modal-box{
    background:#fff;
    width:95%;
    max-width:900px;
    border-radius:10px;
    padding:15px;
    position:relative;
}
.close{
    position:absolute;
    top:8px;
    right:12px;
    font-size:22px;
    cursor:pointer;
}
video{
    width:100%;
    aspect-ratio:16/9;
    background:black;
    border-radius:8px;
}
</style>
</head>

<body>

<<<<<<< HEAD

=======
<!-- ===== HEADER ===== -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<header>
    <div class="logo">▶ YouStream</div>
    <form method="POST" action="../index.php">
        <button class="logout">Logout</button>
    </form>
</header>

<<<<<<< HEAD

=======
<!-- ===== VIDEOS ===== -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div class="container">
    <div id="videos" class="grid"></div>
    <p id="empty" style="display:none;">No videos available</p>
</div>

<<<<<<< HEAD

=======
<!-- ===== MODAL ===== -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div id="modal" class="modal">
    <div class="modal-box">
        <span class="close" onclick="closeModal()">✖</span>
        <video id="player" controls>
            <source id="playerSrc" src="" type="video/mp4">
        </video>
        <h3 id="mTitle"></h3>
        <p id="mDesc"></p>
    </div>
</div>

<script>
const videosDiv = document.getElementById("videos");
const emptyMsg  = document.getElementById("empty");

const modal     = document.getElementById("modal");
const player    = document.getElementById("player");
const playerSrc = document.getElementById("playerSrc");
const mTitle    = document.getElementById("mTitle");
const mDesc     = document.getElementById("mDesc");

<<<<<<< HEAD
=======
/* ===== LOAD VIDEOS ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
api("../api/videos.php").then(data => {
    if (!data || data.length === 0) {
        emptyMsg.style.display = "block";
        return;
    }

<<<<<<< HEAD
    data.reverse().forEach(v => {
=======
    data.forEach(v => {
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
        videosDiv.innerHTML += `
            <div class="card" onclick="openModal(
                '${esc(v.title)}',
                '${v.file_url}',
                '${esc(v.description || "")}'
            )">
                <div class="thumb"></div>
                <div class="title">${esc(v.title)}</div>
                <div class="desc">${esc(v.description || "No description")}</div>
            </div>
        `;
    });
});

<<<<<<< HEAD
=======
/* ===== MODAL ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
function openModal(title, url, desc){
    mTitle.innerText = title;
    mDesc.innerText  = desc;
    playerSrc.src   = url;
    player.load();
    modal.style.display = "flex";
}
function closeModal(){
    player.pause();
    playerSrc.src = "";
    modal.style.display = "none";
}
window.onclick = e => {
    if (e.target === modal) closeModal();
};
function esc(t){
    return t.replace(/[&<>"']/g,m=>({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[m]));
}
</script>

</body>
</html>
