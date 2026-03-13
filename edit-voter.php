<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Voter ID missing.");
}

$id = intval($_GET['id']);
$voterQuery = $conn->query("SELECT * FROM voters WHERE id=$id");
$voter = $voterQuery->fetch_assoc();

if (!$voter) {
    die("Voter not found.");
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $section = trim($_POST['section']);
    $student_id = trim($_POST['student_id']);

    $stmt = $conn->prepare("
        UPDATE voters 
        SET name=?, grade=?, section=?, student_id=? 
        WHERE id=?
    ");

    $stmt->bind_param("ssssi", $name, $grade, $section, $student_id, $id);

    if ($stmt->execute()) {
        $success = "Voter updated successfully!";
        $voterQuery = $conn->query("SELECT * FROM voters WHERE id=$id");
        $voter = $voterQuery->fetch_assoc();
    } else {
        $error = "Error updating voter: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Voter – Admin Portal</title>

<style>

/* GLOBAL */
body{
margin:0;
font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
background:#f8fafc;
color:#1f2937;
}

.layout{
display:flex;
min-height:100vh;
}

/* SIDEBAR (same style as dashboard) */

.sidebar{
width:220px;
background:#0f172a;
color:white;
padding:25px 20px;
display:flex;
flex-direction:column;
}

.sidebar h2{
font-weight:700;
font-size:22px;
margin:0 0 5px 0;
}

.sidebar .nav a{
display:block;
padding:12px 15px;
margin-bottom:10px;
color:#cbd5e1;
font-weight:600;
font-size:15px;
border-radius:6px;
text-decoration:none;
}

.sidebar .nav a:hover,
.sidebar .nav a.active{
background:#6b7280;
color:white;
}

/* CONTENT */

.content{
flex-grow:1;
padding:40px;
display:flex;
justify-content:center;
align-items:flex-start;
background:#f5f5f5;
}

/* CARD */

.card{
background:#fff;
padding:30px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.07);
width:100%;
max-width:500px;
}

.card h2{
margin-bottom:25px;
font-size:1.8rem;
color:#333;
text-align:center;
}

.card input{
width:100%;
padding:12px 15px;
margin:10px 0;
border-radius:6px;
border:1px solid #ccc;
font-size:1rem;
}

.card button{
width:100%;
padding:12px;
margin-top:15px;
border:none;
border-radius:6px;
background:#0f172a;
color:#fff;
font-size:1rem;
cursor:pointer;
transition:0.2s;
}

.card button:hover{
background:#1e293b;
}

.success{
color:#16a34a;
text-align:center;
margin-bottom:10px;
font-weight:500;
}

.error{
color:#dc2626;
text-align:center;
margin-bottom:10px;
font-weight:500;
}

</style>
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->

<aside class="sidebar">
<h2>Admin Portal</h2>

<div class="nav">
<a href="admin-dashboard.php" class="active">Dashboard</a>
<a href="admin-dashboard.php#voters">Voters</a>
<a href="admin-dashboard.php#reports">Reports</a>
<a href="admin-login.php">Logout</a>
</div>

</aside>

<!-- MAIN CONTENT -->

<main class="content">

<div class="card">

<h2>Edit Voter</h2>

<?php if($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<?php if($success): ?>
<p class="success"><?= $success ?></p>
<?php endif; ?>

<form method="POST">

<input type="text" name="name"
value="<?= htmlspecialchars($voter['name']) ?>"
placeholder="Full Name"
required>

<input type="text" name="grade"
value="<?= htmlspecialchars($voter['grade']) ?>"
placeholder="Grade"
required>

<input type="text" name="section"
value="<?= htmlspecialchars($voter['section']) ?>"
placeholder="Section"
required>

<input type="text" name="student_id"
value="<?= htmlspecialchars($voter['student_id']) ?>"
placeholder="Student ID"
maxlength="6"
required>

<button type="submit">Update Voter</button>

</form>

</div>

</main>

</div>

</body>
</html>