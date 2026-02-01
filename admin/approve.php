<?php
session_start();

<<<<<<< HEAD

if (isset($_GET['stream'])) {

    $file = "/opt/lampp/htdocs" . urldecode($_GET['stream']);

    if (!$file || strpos($file, realpath(__DIR__ . "/..")) !== 0 || !file_exists($file)) {
=======
/* ================= VIDEO STREAMING ================= */
if (isset($_GET['stream'])) {

    $file = "C:/xampp/htdocs" . urldecode($_GET['stream']);

    if (strpos($file, '..') !== false || !file_exists($file)) {
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
        http_response_code(404);
        exit;
    }

    $size  = filesize($file);
    $start = 0;
    $end   = $size - 1;

    header("Content-Type: video/mp4");
    header("Accept-Ranges: bytes");

    if (isset($_SERVER['HTTP_RANGE'])) {
        preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $m);
        $start = intval($m[1]);
        if ($m[2] !== '') $end = intval($m[2]);
        http_response_code(206);
        header("Content-Range: bytes $start-$end/$size");
    }

    header("Content-Length: " . ($end - $start + 1));

    $fp = fopen($file, 'rb');
    fseek($fp, $start);

    while (!feof($fp) && ftell($fp) <= $end) {
        echo fread($fp, 8192);
        flush();
    }

    fclose($fp);
    exit;
}

<<<<<<< HEAD


$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database failed");

=======
/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database failed");

/* ================= ADMIN CHECK ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$admin_id = $_SESSION['user']['id'];
$msg = "";

<<<<<<< HEAD
=======
/* ================= ACTIONS ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $stmt = $conn->prepare("UPDATE videos SET status='approved', approved_by=?, denied_by=NULL WHERE id=?");
        $stmt->bind_param("ii", $admin_id, $_POST['approve']);
        $stmt->execute();
        $msg = "✅ Video approved successfully";
    }

    if (isset($_POST['deny'])) {
        $stmt = $conn->prepare("UPDATE videos SET status='denied', denied_by=?, approved_by=NULL WHERE id=?");
        $stmt->bind_param("ii", $admin_id, $_POST['deny']);
        $stmt->execute();
        $msg = "❌ Video denied";
    }

    if (isset($_POST['delete'])) {
        $id = (int)$_POST['delete'];
        $row = $conn->query("SELECT file_url FROM videos WHERE id=$id")->fetch_assoc();
        if ($row && file_exists("C:/xampp/htdocs" . $row['file_url'])) {
            unlink("C:/xampp/htdocs" . $row['file_url']);
        }
        $conn->query("DELETE FROM videos WHERE id=$id");
        $msg = "🗑 Video deleted permanently";
    }
}

<<<<<<< HEAD
=======
/* ================= FETCH VIDEOS ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$videos = $conn->query("
    SELECT 
        v.*, 
        u.name AS uploader, 
        a1.name AS approved_by_name, 
        a2.name AS denied_by_name
    FROM videos v
    LEFT JOIN users u ON u.id = v.uploaded_by
    LEFT JOIN users a1 ON a1.id = v.approved_by
    LEFT JOIN users a2 ON a2.id = v.denied_by
    ORDER BY v.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin | Video Moderation</title>

<style>
body{margin:0;font-family:Arial;background:#f2f4f7}

<<<<<<< HEAD
header{background:#1e88e5;color:#fff;padding:16px 30px;font-size:18px;font-weight:bold}

=======
/* HEADER */
header{background:#1e88e5;color:#fff;padding:16px 30px;font-size:18px;font-weight:bold}

/* TOOLBAR */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.toolbar{background:#fff;padding:12px 30px;display:flex;border-bottom:1px solid #ddd}
.toolbar .left{flex:1}
.toolbar .center{flex:1;text-align:center}
.toolbar .right{flex:1;text-align:right}
.toolbar input,.toolbar select{padding:7px 10px;border-radius:6px;border:1px solid #ccc}
.toolbar a{background:red;color:#fff;text-decoration:none;padding:8px 14px;border-radius:6px;font-weight:bold}

<<<<<<< HEAD
=======
/* TABLE */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.container{padding:30px}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{padding:12px;border-bottom:1px solid #ddd;vertical-align:middle}
th{background:#f5f7fa;text-align:left}
th.center,td.center{text-align:center}
td.actions{text-align:center;white-space:nowrap}

<<<<<<< HEAD
=======
/* BADGES */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.badge{padding:4px 10px;border-radius:4px;color:#fff;font-size:12px}
.pending{background:orange}
.approved{background:green}
.denied{background:red}

<<<<<<< HEAD
=======
/* BUTTONS */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.actions button{border:none;padding:6px 10px;border-radius:4px;cursor:pointer;margin:0 2px}
.view{background:#1e88e5;color:#fff}
.approve{background:green;color:#fff}
.deny{background:red;color:#fff}
.delete{background:#333;color:#fff}

<<<<<<< HEAD

=======
/* PAGINATION */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.pagination{margin-top:20px;display:flex;justify-content:center;gap:6px}
.pagination button{padding:8px 14px;border:none;border-radius:6px;background:#e0e0e0;font-weight:bold;cursor:pointer}
.pagination button.active{background:#1e88e5;color:#fff}

<<<<<<< HEAD
=======
/* VIDEO MODAL */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);justify-content:center;align-items:center}
.modal.show{display:flex}
.modal-box{background:#000;padding:10px;width:800px;max-width:90%;height:450px;border-radius:8px}
video{width:100%;height:100%;object-fit:contain}

<<<<<<< HEAD
=======
/* MESSAGE POPUP */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
.msg-modal{
    position:fixed;
    top:20px;
    right:20px;
    background:#323232;
    color:#fff;
    padding:15px 20px;
    border-radius:6px;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
    display:none;
    z-index:9999;
    animation:slideIn .4s ease;
}
@keyframes slideIn{
    from{transform:translateX(100%);opacity:0}
    to{transform:translateX(0);opacity:1}
}
</style>
</head>

<body>

<header>🎬 Admin Panel — Video Moderation</header>

<div class="toolbar">
    <div class="left"><input type="text" id="search" placeholder="Search..."></div>
    <div class="center">
        <select id="sort">
            <option value="">Sort by</option>
            <option value="title">Title</option>
            <option value="uploader">Uploader</option>
            <option value="status">Status</option>
        </select>
    </div>
    <div class="right"><a href="dashboard.php">⬅ Back</a></div>
</div>

<div class="container">

<table id="videoTable">
<thead>
<tr>
    <th class="center">#</th>
    <th>Title</th>
    <th>Uploader</th>
    <th class="center">Status</th>
    <th class="center">Actions</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($v=$videos->fetch_assoc()): ?>
<tr>
<td class="center"><?= $no++ ?></td>
<td><?= htmlspecialchars($v['title']) ?></td>
<td><?= htmlspecialchars($v['uploader']) ?></td>
<td class="center">
<?php if($v['status']=='approved'): ?>
<span class="badge approved">Approved by <?= htmlspecialchars($v['approved_by_name']) ?></span>
<?php elseif($v['status']=='denied'): ?>
<span class="badge denied">Denied by <?= htmlspecialchars($v['denied_by_name']) ?></span>
<?php else: ?>
<span class="badge pending">Pending</span>
<?php endif; ?>
</td>
<td class="actions">
<button class="view" onclick="openVideo('<?= $v['file_url'] ?>')">View</button>
<?php if($v['status']=='pending'): ?>
<form method="POST" style="display:inline">
<input type="hidden" name="approve" value="<?= $v['id'] ?>">
<button class="approve">✔</button>
</form>
<form method="POST" style="display:inline">
<input type="hidden" name="deny" value="<?= $v['id'] ?>">
<button class="deny">✖</button>
</form>
<?php endif; ?>
<form method="POST" style="display:inline">
<input type="hidden" name="delete" value="<?= $v['id'] ?>">
<button class="delete">🗑</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div class="pagination" id="pagination"></div>
</div>

<<<<<<< HEAD
=======
<!-- VIDEO MODAL -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div class="modal" id="modal" onclick="closeVideo()">
<div class="modal-box" onclick="event.stopPropagation()">
<video id="player" controls>
<source id="videoSource" type="video/mp4">
</video>
</div>
</div>
<<<<<<< HEAD
<div class="msg-modal" id="msgPopup"><?= htmlspecialchars($msg) ?></div>

<script>

=======

<!-- MESSAGE POPUP -->
<div class="msg-modal" id="msgPopup"><?= htmlspecialchars($msg) ?></div>

<script>
/* MESSAGE POPUP */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
const msg="<?= addslashes($msg) ?>";
if(msg){
    const popup=document.getElementById("msgPopup");
    popup.style.display="block";
    setTimeout(()=>popup.style.display="none",4000);
}

<<<<<<< HEAD

=======
/* VIDEO */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
const modal=document.getElementById('modal');
const player=document.getElementById('player');
const videoSource=document.getElementById('videoSource');
function openVideo(file){
    videoSource.src="approve.php?stream="+encodeURI(file);
    player.load();player.play();modal.classList.add('show');
}
function closeVideo(){
    player.pause();player.currentTime=0;videoSource.src="";
    modal.classList.remove('show');
}

<<<<<<< HEAD
=======
/* SEARCH */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
const table=document.getElementById("videoTable");
let rows=[...table.querySelectorAll("tbody tr")];
document.getElementById("search").onkeyup=function(){
    const v=this.value.toLowerCase();
    rows.forEach(r=>r.style.display=r.innerText.toLowerCase().includes(v)?"":"none");
};

<<<<<<< HEAD
=======
/* SORT */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
document.getElementById("sort").onchange=function(){
    const i={title:1,uploader:2,status:3}[this.value];
    if(!i) return;
    rows.sort((a,b)=>a.cells[i].innerText.localeCompare(b.cells[i].innerText));
    rows.forEach(r=>table.querySelector("tbody").appendChild(r));
};

<<<<<<< HEAD
=======
/* PAGINATION */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
const perPage=10;
const pages=Math.ceil(rows.length/perPage);
const pagination=document.getElementById("pagination");
function showPage(p){
    rows.forEach((r,i)=>r.style.display=(i>=(p-1)*perPage && i<p*perPage)?"":"none");
    [...pagination.children].forEach(b=>b.classList.remove("active"));
    pagination.children[p-1].classList.add("active");
}
for(let i=1;i<=pages;i++){
    const b=document.createElement("button");
    b.textContent=i;
    b.onclick=()=>showPage(i);
    pagination.appendChild(b);
}
if(pages) showPage(1);
</script>

</body>
</html>
