<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $section = trim($_POST['section']);
    $student_id = trim($_POST['student_id']);

    if (!$name || !$grade || !$section || strlen($student_id) != 6) {
        $error = "All fields required. Student ID must be 6 digits.";
    } else {

        // Check if ID already exists
        $check = $conn->prepare("SELECT id FROM voters WHERE student_id=?");
        $check->bind_param("s", $student_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Student ID already exists.";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO voters 
                (name, grade, section, student_id, verified, hasVoted)
                VALUES (?, ?, ?, ?, 1, 0)
            ");
            $stmt->bind_param("ssss", $name, $grade, $section, $student_id);

            if ($stmt->execute()) {
                $success = "Voter added successfully!";
            } else {
                $error = "Error adding voter.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Voter</title>
<link rel="stylesheet" href="admin-login.css">
</head>
<body>

<div class="login-box">
  <h2>Add Voter</h2>

  <?php if($error): ?>
    <p class="error"><?= $error ?></p>
  <?php endif; ?>

  <?php if($success): ?>
    <p style="color:green;"><?= $success ?></p>
  <?php endif; ?>

  <form method="POST">

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="text" name="grade" placeholder="Grade" required>
    <input type="text" name="section" placeholder="Section" required>
    <input type="text" name="student_id" placeholder="6-digit Student ID" maxlength="6" required>

    <button type="submit">Add Voter</button>
  </form>

  <br>
  <a href="voters.php">Back</a>

</div>

</body>
</html>