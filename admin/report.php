<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

<<<<<<< HEAD
=======
/* ================= DATABASE ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$conn = new mysqli("localhost", "root", "", "stream_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

<<<<<<< HEAD
=======
/* ============ BASIC AUTH CHECK ============= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (!isset($_SESSION['user'])) {
    die("Access denied");
}

<<<<<<< HEAD
=======
/* ================= DATE FILTER ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$from_date = $_GET['from'] ?? '';
$to_date   = $_GET['to'] ?? '';

$date_sql = '';
if ($from_date && $to_date) {
    $date_sql = " AND DATE(v.created_at) BETWEEN '$from_date' AND '$to_date' ";
}

<<<<<<< HEAD
=======
/* ================= PDF EXPORT ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
if (isset($_GET['pdf'])) {
    require __DIR__ . '/../lib/fpdf/fpdf.php';

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'System Report',0,1,'C');
    $pdf->Ln(5);

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(10,8,'#',1);
    $pdf->Cell(55,8,'Title',1);
    $pdf->Cell(40,8,'Uploader',1);
    $pdf->Cell(40,8,'Date',1);
    $pdf->Cell(30,8,'Status',1);
    $pdf->Ln();

    $result = $conn->query("
        SELECT v.title, COALESCE(u.name,'Unknown') AS name, v.created_at, v.status,
               a1.name AS approved_by_name, a2.name AS denied_by_name
        FROM videos v
<<<<<<< HEAD
        LEFT JOIN users u ON v.uploaded_by = u.id
=======
        LEFT JOIN users u ON v.user_id = u.id
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
        LEFT JOIN users a1 ON v.approved_by = a1.id
        LEFT JOIN users a2 ON v.denied_by = a2.id
        WHERE 1=1 $date_sql
        ORDER BY v.created_at DESC
    ");

    $pdf->SetFont('Arial','',10);
    $i = 1;
    while ($row = $result->fetch_assoc()) {
        $status_text = 'Pending';
        if ($row['status'] === 'approved') $status_text = 'Approved by ' . ($row['approved_by_name'] ?? 'Admin');
        if ($row['status'] === 'denied')   $status_text = 'Denied by ' . ($row['denied_by_name'] ?? 'Admin');

        $pdf->Cell(10,8,$i++,1);
        $pdf->Cell(55,8,$row['title'],1);
        $pdf->Cell(40,8,$row['name'],1);
        $pdf->Cell(40,8,$row['created_at'],1);
        $pdf->Cell(30,8,$status_text,1);
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}

<<<<<<< HEAD
=======
/* ================= COUNTS ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$total_users  = $conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()['total'];
$total_videos = $conn->query("SELECT COUNT(*) total FROM videos")->fetch_assoc()['total'];
$approved     = $conn->query("SELECT COUNT(*) total FROM videos WHERE status='approved'")->fetch_assoc()['total'];
$pending      = $conn->query("SELECT COUNT(*) total FROM videos WHERE status='pending'")->fetch_assoc()['total'];
$denied       = $conn->query("SELECT COUNT(*) total FROM videos WHERE status='denied'")->fetch_assoc()['total'];

<<<<<<< HEAD
=======
/* ================= PAGINATION ================= */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
$limit = 10;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$total_rows  = $conn->query("SELECT COUNT(*) total FROM videos")->fetch_assoc()['total'];
$total_pages = max(1, ceil($total_rows / $limit));

$videos = $conn->query("
    SELECT v.title, COALESCE(u.name,'Unknown') AS name, v.created_at, v.status,
           a1.name AS approved_by_name, a2.name AS denied_by_name
    FROM videos v
<<<<<<< HEAD
    LEFT JOIN users u ON v.uploaded_by = u.id
=======
    LEFT JOIN users u ON v.user_id = u.id
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    LEFT JOIN users a1 ON v.approved_by = a1.id
    LEFT JOIN users a2 ON v.denied_by = a2.id
    WHERE 1=1 $date_sql
    ORDER BY v.created_at DESC
    LIMIT $limit OFFSET $offset
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>System Report</title>

<style>
<<<<<<< HEAD

=======
/* Keep all your existing CSS unchanged */
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
body{font-family:Arial;background:#f4f6fb;padding:20px}
h1{margin-bottom:15px}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;margin-bottom:25px}
.card{background:#fff;padding:20px;border-radius:10px;text-align:center;box-shadow:0 4px 14px rgba(0,0,0,.08)}
.card h2{color:#007bff;margin:0}
form{background:#fff;padding:15px;border-radius:8px;margin-bottom:20px}
.control-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.control-left,.control-center,.control-right{display:flex;align-items:center;gap:8px}
.btn{padding:10px 16px;border-radius:6px;text-decoration:none;font-weight:bold;border:none;cursor:pointer}
.btn-filter{background:#6c757d;color:#fff}
.btn-export{background:#007bff;color:#fff}
.btn-back{background:#2c3e50;color:#fff}
table{width:100%;background:#fff;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#007bff;color:#fff}
td.num{text-align:center;font-weight:bold}
.status-approved{color:#28a745;font-weight:bold}
.status-pending{color:#f39c12;font-weight:bold}
.status-denied{color:#e74c3c;font-weight:bold}
.pagination{text-align:center;margin-top:20px}
.pagination a{padding:6px 12px;border:1px solid #007bff;color:#007bff;text-decoration:none;margin:2px;border-radius:4px}
.pagination a.active{background:#007bff;color:#fff}
</style>
</head>

<body>

<h1>📊 System Report</h1>

<div class="cards">
    <div class="card"><h2><?= $total_users ?></h2><p>Total Users</p></div>
    <div class="card"><h2><?= $total_videos ?></h2><p>Total Videos</p></div>
    <div class="card"><h2><?= $approved ?></h2><p>Approved</p></div>
    <div class="card"><h2><?= $pending ?></h2><p>Pending</p></div>
    <div class="card"><h2><?= $denied ?></h2><p>Denied</p></div>
</div>

<form method="get">
<div class="control-row">

<<<<<<< HEAD
=======
    <!-- FILTER -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    <div class="control-left">
        From <input type="date" name="from" value="<?= $from_date ?>">
        To <input type="date" name="to" value="<?= $to_date ?>">
        <button class="btn btn-filter">Filter</button>
    </div>

<<<<<<< HEAD
=======
    <!-- EXPORT -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    <div class="control-center">
        <a class="btn btn-export" href="?pdf=1&from=<?= $from_date ?>&to=<?= $to_date ?>">Export PDF</a>
    </div>

<<<<<<< HEAD
    
=======
    <!-- BACK -->
>>>>>>> ad882af29aafff4adb9974575813ea7e6f8415c7
    <div class="control-right">
        <a href="dashboard.php" class="btn btn-back">⬅ Back</a>
    </div>

</div>
</form>

<table>
<tr>
    <th>#</th>
    <th>Title</th>
    <th>Uploader</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php $number = $offset + 1; while ($row = $videos->fetch_assoc()): ?>
<tr>
    <td class="num"><?= $number++ ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= $row['created_at'] ?></td>
    <td class="status-<?= $row['status'] ?>">
        <?php
        $status_text = 'Pending';
        if ($row['status'] === 'approved') $status_text = 'Approved by ' . ($row['approved_by_name'] ?? 'Admin');
        if ($row['status'] === 'denied')   $status_text = 'Denied by ' . ($row['denied_by_name'] ?? 'Admin');
        echo $status_text;
        ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination">
<?php for ($i = 1; $i <= $total_pages; $i++): ?>
<a class="<?= $i == $page ? 'active' : '' ?>"
   href="?page=<?= $i ?>&from=<?= $from_date ?>&to=<?= $to_date ?>">
   <?= $i ?>
</a>
<?php endfor; ?>
</div>

</body>
</html>
