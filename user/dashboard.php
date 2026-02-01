<?php 
session_start();
<<<<<<< HEAD
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


=======

/* ================= DATABASE ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database connection failed");

if (!isset($_SESSION['user'])) die("Login required");

$user_id = $_SESSION['user']['id'];
$user    = $_SESSION['user'];

$msg = "";

<<<<<<< HEAD
=======
/* ================= UPLOAD ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_POST['upload_video'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $file  = $_FILES['video'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['mp4','webm','ogg'])) {

<<<<<<< HEAD
        if (!is_dir(__DIR__ . "/../uploads/videos")) mkdir(__DIR__ . "/../uploads/videos",0777,true);

        $filename = uniqid() . ".$ext";
        $path = "/stream/uploads/videos/$filename"; 
        $serverPath = __DIR__ . "/../uploads/videos/$filename"; 

        move_uploaded_file($file['tmp_name'], $serverPath);
=======
        if (!is_dir("uploads/videos")) mkdir("uploads/videos",0777,true);

        $path = "/stream/uploads/videos/".uniqid().".$ext";
        move_uploaded_file($file['tmp_name'], "C:/xampp/htdocs".$path);
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7

        $stmt = $conn->prepare(
            "INSERT INTO videos (title,description,file_url,status,uploaded_by,created_at)
             VALUES (?,?,?,'pending',?,NOW())"
        );
        $stmt->bind_param("sssi",$title,$desc,$path,$user_id);
        $stmt->execute();

        $msg = "✅ Video uploaded (pending approval)";
    }
}

<<<<<<< HEAD
=======
/* ================= PASSWORD ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];

    $row = $conn->query("SELECT password FROM users WHERE id=$user_id")->fetch_assoc();

    if (password_verify($current, $row['password'])) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hash' WHERE id=$user_id");
        $msg = "✅ Password updated";
    } else {
        $msg = "❌ Current password incorrect";
    }
}

<<<<<<< HEAD

=======
/* ================= PAGINATION ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$perPage = 10; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $perPage;

$totalVideos = $conn->query(
    "SELECT COUNT(*) c FROM videos WHERE uploaded_by=$user_id"
)->fetch_assoc()['c'];

$totalPages = ceil($totalVideos / $perPage);

<<<<<<< HEAD
$videos = $conn->query(
    "SELECT 
        v.*,
        COUNT(vw.id) AS views
     FROM videos v
     LEFT JOIN video_views vw ON vw.video_id = v.id
     WHERE v.uploaded_by = $user_id
     GROUP BY v.id
     ORDER BY v.created_at DESC
     LIMIT $perPage OFFSET $offset"
);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['count_view'])) {
    $video_id = (int)$_POST['video_id'];
    
    $exists = $conn->query("SELECT id FROM video_views WHERE video_id=$video_id AND user_id=$user_id")->fetch_assoc();
    if (!$exists) {
        $stmt = $conn->prepare("INSERT INTO video_views (video_id,user_id,created_at) VALUES (?,?,NOW())");
        $stmt->bind_param("ii",$video_id,$user_id);
        $stmt->execute();
    }
    exit; 
}
=======
/* ================= VIDEOS ================= */
$videos = $conn->query(
    "SELECT * FROM videos 
     WHERE uploaded_by=$user_id 
     ORDER BY created_at DESC 
     LIMIT $perPage OFFSET $offset"
);
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial;background:#f1f3f6}

header{background:#1e88e5;color:#fff;padding:16px 25px;font-size:22px;font-weight:bold}
.layout{display:flex}
.sidebar{width:230px;background:#fff;padding:20px;box-shadow:2px 0 10px rgba(0,0,0,.05)}
.sidebar a{display:block;padding:12px;margin-bottom:10px;border-radius:8px;color:#333;text-decoration:none;font-weight:bold}
.sidebar a:hover{background:#e3f2fd;color:#1e88e5}
.container{flex:1;padding:30px}

.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px}
.card{background:#fff;border-radius:12px;box-shadow:0 6px 14px rgba(0,0,0,.08);cursor:pointer}
.thumb{background:#000;height:160px;border-radius:12px 12px 0 0;position:relative}
.thumb::after{content:"▶";color:#fff;font-size:42px;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)}
.info{padding:14px}
.status{font-size:12px;font-weight:bold}
.pending{color:#f59e0b}.approved{color:#16a34a}.denied{color:#dc2626}

.pagination{display:flex;justify-content:center;margin-top:30px;gap:8px}
.pagination a{padding:8px 14px;background:#fff;border-radius:6px;text-decoration:none;color:#1e88e5;font-weight:bold}
.pagination a.active{background:#1e88e5;color:#fff}

.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:999;justify-content:center;align-items:center}
.modal-box{background:#fff;width:420px;padding:22px;border-radius:14px;display:flex;flex-direction:column;align-items:center;position:relative}
.close{cursor:pointer;font-size:18px;font-weight:bold;position:absolute;top:10px;right:10px}

input,textarea{width:100%;padding:12px;margin-top:10px;border:1px solid #ddd;border-radius:8px}
button{width:100%;margin-top:20px;padding:12px;background:#1e88e5;border:none;border-radius:8px;color:#fff;font-weight:bold}
.preview{display:none;width:100%;margin-top:10px}

.msg-text{text-align:center;font-size:16px;font-weight:bold;padding:30px}
</style>
</head>

<body>

<header>🎥 User Dashboard</header>

<div class="layout">
<aside class="sidebar">
    <a href="#">📹 My Videos</a>
    <a href="#" onclick="openModal('uploadModal')">⬆ Upload</a>
    <a href="#" onclick="openModal('profileModal')">👤 Profile</a>
    <a href="../index.php">🚪 Logout</a>
</aside>

<main class="container">

<h2 style="margin-bottom:20px">My Uploaded Videos</h2>

<div class="grid">
<?php while($v=$videos->fetch_assoc()): ?>
<<<<<<< HEAD
<div class="card" data-id="<?= $v['id'] ?>" onclick="playVideo('<?= $v['file_url'] ?>', <?= $v['id'] ?>, <?= $v['uploaded_by'] ?>)">
=======
<div class="card" onclick="playVideo('<?= $v['file_url'] ?>')">
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    <div class="thumb"></div>
    <div class="info">
        <b><?= htmlspecialchars($v['title']) ?></b>
        <div class="status <?= $v['status'] ?>"><?= ucfirst($v['status']) ?></div>
<<<<<<< HEAD
        <div class="views" style="font-size:12px;color:#555;margin-top:4px">
            👁 <?= (int)$v['views'] ?> views
        </div>
=======
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    </div>
</div>
<?php endwhile; ?>
</div>

<div class="pagination">
<?php if($page>1): ?><a href="?page=<?= $page-1 ?>">« Prev</a><?php endif; ?>
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?= $i ?>" class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
<?php endfor; ?>
<?php if($page<$totalPages): ?><a href="?page=<?= $page+1 ?>">Next »</a><?php endif; ?>
</div>

</main>
</div>

<?php if($msg): ?>
<div id="msgModal" class="modal" style="display:flex">
<div class="modal-box">
<span class="close" onclick="closeModal('msgModal')">✖</span>
<div class="msg-text"><?= $msg ?></div>
</div>
</div>
<?php endif; ?>

<<<<<<< HEAD
=======
<!-- Player Modal -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div id="playerModal" class="modal">
<div class="modal-box" style="max-width:90%; width:auto; justify-content:center; align-items:center;">
    <span class="close" onclick="closeModal('playerModal')">✖</span>
    <video id="player" controls style="width:100%; max-width:720px; max-height:70vh;"></video>
</div>
</div>

<<<<<<< HEAD

=======
<!-- Upload Modal -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div id="uploadModal" class="modal">
<div class="modal-box">
<span class="close" onclick="closeModal('uploadModal')">✖</span>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title" required>
<textarea name="description" placeholder="Description"></textarea>
<input type="file" name="video" required onchange="previewVideo(this)">
<video id="videoPreview" class="preview" controls></video>
<button name="upload_video">Upload</button>
</form>
</div>
</div>

<<<<<<< HEAD

=======
<!-- Profile Modal -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div id="profileModal" class="modal">
<div class="modal-box" style="align-items:flex-start;">
    <span class="close" onclick="closeModal('profileModal')">✖</span>
    <p><b>Name:</b> <?= htmlspecialchars($user['name']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
    <form method="POST">
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <button name="change_password">Change Password</button>
    </form>
</div>
</div>

<script>
function openModal(id){document.getElementById(id).style.display="flex"}

function closeModal(id){
    const modal=document.getElementById(id);
    modal.style.display="none";

    if(id==="playerModal"){
        const player=document.getElementById("player");
        player.pause();
        player.currentTime=0;
        player.src="";
    }

    if(id==="uploadModal"){
        const preview=document.getElementById("videoPreview");
        preview.pause();
        preview.currentTime=0;
        preview.src="";
        preview.style.display="none";
    }
}

function previewVideo(input){
    const p=document.getElementById("videoPreview");
    p.src=URL.createObjectURL(input.files[0]);
    p.style.display="block";
}

<<<<<<< HEAD
function playVideo(src, videoId, uploadedBy){
    const player = document.getElementById("player");
    player.src = src.startsWith("/") ? src : "/" + src;
    player.load();
    player.play().catch(()=>{});  

    openModal("playerModal");

    if(<?= $user_id ?> !== uploadedBy){
        fetch("../api/countView.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "video_id=" + videoId
        })
        .then(response => response.text())
        .then(views => {
            const viewDiv = document.querySelector(`.card[data-id='${videoId}'] .views`);
            if(viewDiv){
                viewDiv.innerText = "👁 " + views + " views";
            }
        })
        .catch(err => console.error("View count error:", err));
    }
}

=======
function playVideo(src){
    const p=document.getElementById("player");
    p.src=src;
    openModal("playerModal");
}
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
</script>

</body>
</html>
