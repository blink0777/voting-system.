<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

if (isset($_POST['create'])) {

    $title = $_POST['title'];
    $school_year = $_POST['school_year'];

    $stmt = $conn->prepare("
        INSERT INTO elections (title, school_year, status)
        VALUES (?, ?, 'closed')
    ");
    $stmt->bind_param("ss", $title, $school_year);
    $stmt->execute();

    header("Location: admin-dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Election</title>
<link rel="stylesheet" href="admin-dashboard.css">
</head>
<body>

<div class="layout">
<main class="content">
<h2>Create New Election</h2>

<form method="POST">
    <label>Election Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>School Year (Example: 2027-2028)</label><br>
    <input type="text" name="school_year" required><br><br>

    <button type="submit" name="create" class="btn">Create Election</button>
</form>

</main>
</div>

</body>
</html>