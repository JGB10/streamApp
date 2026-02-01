<?php
session_start();

<<<<<<< HEAD
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database connection failed");


=======
/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) die("Database connection failed");

/* ================= ADMIN ACCESS ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$popupMessage = "";

<<<<<<< HEAD
=======
/* ================= ADD USER ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_POST['add_user'])) {
    $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)"
    );
    $stmt->bind_param(
        "ssss",
        $_POST['name'],
        $_POST['email'],
        $passwordHash,
        $_POST['role']
    );
    $stmt->execute();
    $popupMessage = "✅ User added successfully";
}

<<<<<<< HEAD
=======
/* ================= UPDATE USER ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_POST['edit_user'])) {
    $stmt = $conn->prepare(
        "UPDATE users SET name=?, email=?, role=? WHERE id=?"
    );
    $stmt->bind_param(
        "sssi",
        $_POST['edit_name'],
        $_POST['edit_email'],
        $_POST['edit_role'],
        $_POST['edit_id']
    );
    $stmt->execute();
    $popupMessage = "✏️ User updated successfully";
}

<<<<<<< HEAD
=======
/* ================= DELETE USER ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_POST['delete_user'])) {
    if ((int)$_POST['user_id'] === (int)$_SESSION['user']['id']) {
        $popupMessage = "❌ You cannot delete your own account";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $_POST['user_id']);
        $stmt->execute();
        $popupMessage = "🗑 User deleted successfully";
    }
}

<<<<<<< HEAD
=======
/* ================= LIMIT ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$limitOptions = [5,10,25,50,100];
$limit = $_GET['limit'] ?? 10;
if ($limit !== 'all' && !in_array((int)$limit, $limitOptions)) {
    $limit = 10;
}

<<<<<<< HEAD
=======
/* ================= PAGINATION (FIXED NOTICE) ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$pageInput = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $pageInput);

$offset = ($limit === 'all') ? 0 : ($page - 1) * $limit;

$total = $conn->query("SELECT COUNT(*) t FROM users")->fetch_assoc()['t'];
$totalPages = ($limit === 'all') ? 1 : ceil($total / $limit);

<<<<<<< HEAD
=======
/* ================= FETCH USERS ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$sql = "SELECT * FROM users ORDER BY id DESC";
if ($limit !== 'all') {
    $sql .= " LIMIT $offset, $limit";
}
$users = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin | User Management</title>

<style>
body{margin:0;font-family:Arial;background:#f1f3f8}
header{background:#1e88e5;color:#fff;padding:16px;font-size:20px}
.container{padding:25px}

.toolbar{display:flex;gap:10px;margin-bottom:15px}
.toolbar .left,.toolbar .center,.toolbar .right{flex:1}
.toolbar .center{text-align:center}
.toolbar .right{text-align:right}

input,select{padding:10px;border:1px solid #ccc;border-radius:4px}
button,a{padding:10px 14px;border:none;border-radius:4px;color:#fff;cursor:pointer}
.add{background:#1e88e5}
.back{background:#607d8b}
.edit{background:#ff9800}
.delete{background:#e53935}
.save{background:#4caf50}

.card{background:#fff;border-radius:8px;padding:15px}

<<<<<<< HEAD
=======
/* ===== TABLE FIX (NAME + EMAIL ONLY) ===== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #ddd;vertical-align:middle}
th{background:#f5f7fa;text-align:center}
td{text-align:left}

th:nth-child(1),td:nth-child(1),
th:nth-child(4),td:nth-child(4),
th:nth-child(5),td:nth-child(5){text-align:center}

th:nth-child(2),td:nth-child(2){
    width:22%;text-align:left;font-weight:normal;
    white-space:normal;word-break:break-word;
}
th:nth-child(3),td:nth-child(3){
    width:28%;text-align:left;font-family:monospace;
    white-space:normal;word-break:break-all;
}
<<<<<<< HEAD

=======
/* ======================================== */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7

.badge{padding:5px 10px;border-radius:4px;font-size:12px;color:#fff}
.admin{background:#673ab7}
.user{background:#607d8b}

.pagination{text-align:center;margin-top:20px}
.pagination a{
    padding:8px 12px;border:1px solid #ccc;
    margin:0 3px;text-decoration:none;color:#333;border-radius:4px
}
.pagination a.active{background:#1e88e5;color:#fff}

.modal{
    display:none;position:fixed;inset:0;
    background:rgba(0,0,0,.6);
    justify-content:center;align-items:center;z-index:999
}
.modal-box{background:#fff;padding:25px;border-radius:10px;width:420px;position:relative}
.close{position:absolute;top:10px;right:10px;cursor:pointer}

.popup{
    display:none;position:fixed;top:20px;right:20px;
    background:#323232;color:#fff;padding:15px 20px;
    border-radius:6px;font-size:14px
}
</style>
</head>

<body>

<header>👮 Admin Panel — User Management</header>

<div class="container">

<div class="toolbar">
<div class="left"><input id="search" placeholder="Search user"></div>

<div class="center">
<form>
<select name="limit" onchange="this.form.submit()">
<?php foreach($limitOptions as $o): ?>
<option value="<?= $o ?>" <?= $limit==$o?'selected':'' ?>><?= $o ?></option>
<?php endforeach; ?>
<option value="all" <?= $limit==='all'?'selected':'' ?>>ALL</option>
</select>
</form>
</div>

<div class="right">
<button class="add" onclick="openAdd()">➕ Add User</button>
<a href="dashboard.php" class="back">⬅ Back</a>
</div>
</div>

<div class="card">
<table id="userTable">
<tr>
<th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th>
</tr>

<?php $n=$offset+1; while($u=$users->fetch_assoc()): ?>
<tr>
<td><?= $n++ ?></td>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><span class="badge <?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
<td>
<button class="edit"
onclick="openEdit('<?= $u['id'] ?>','<?= htmlspecialchars($u['name'],ENT_QUOTES) ?>','<?= htmlspecialchars($u['email'],ENT_QUOTES) ?>','<?= $u['role'] ?>')">
Edit
</button>

<form method="POST" style="display:inline" onsubmit="return confirm('Delete user?')">
<input type="hidden" name="user_id" value="<?= $u['id'] ?>">
<button name="delete_user" class="delete">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php if($limit!=='all'): ?>
<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?= $i ?>&limit=<?= $limit ?>" class="<?= $i==$page?'active':'' ?>">
<?= $i ?>
</a>
<?php endfor; ?>
</div>
<?php endif; ?>
</div>
</div>

<<<<<<< HEAD
=======
<!-- ADD USER MODAL -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div class="modal" id="addModal">
<div class="modal-box">
<span class="close" onclick="closeAdd()">✖</span>
<form method="POST">
<input name="name" placeholder="Full name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button name="add_user" class="save" style="width:100%;margin-top:15px">Add User</button>
</form>
</div>
</div>

<<<<<<< HEAD

=======
<!-- EDIT MODAL -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
<div class="modal" id="editModal">
<div class="modal-box">
<span class="close" onclick="closeEdit()">✖</span>
<form method="POST">
<input type="hidden" name="edit_id" id="edit_id">
<input name="edit_name" id="edit_name" required>
<input name="edit_email" id="edit_email" required>
<select name="edit_role" id="edit_role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button name="edit_user" class="save" style="width:100%;margin-top:15px">Update</button>
</form>
</div>
</div>

<div class="popup" id="popup"><?= htmlspecialchars($popupMessage) ?></div>

<script>
function openAdd(){ addModal.style.display="flex"; }
function closeAdd(){ addModal.style.display="none"; }

function openEdit(id,n,e,r){
edit_id.value=id;
edit_name.value=n;
edit_email.value=e;
edit_role.value=r;
editModal.style.display="flex";
}
function closeEdit(){ editModal.style.display="none"; }

search.onkeyup=function(){
[...userTable.rows].slice(1).forEach(r=>{
r.style.display=r.innerText.toLowerCase().includes(this.value.toLowerCase())?"":"none";
});
};

<?php if($popupMessage): ?>
popup.style.display="block";
setTimeout(()=>popup.style.display="none",3000);
<?php endif; ?>
</script>

</body>
</html>
