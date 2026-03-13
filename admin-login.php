<?php
session_start();
include "db_connect.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['adminId']);
    $password = trim($_POST['adminPassword']);

    if (!empty($username) && !empty($password)) {

        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            // Compare encrypted password (MD5)
            if (md5($password) === $admin['password']) {

                $_SESSION['admin'] = $admin['username'];
                header("Location: admin-dashboard.php");
                exit();

            } else {
                $error = "Incorrect password!";
            }

        } else {
            $error = "Admin not found!";
        }

    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="admin-login.css">
</head>
<body>

<nav class="header-box">
    <div class="logo">
        <img src="images.jpg" alt="School Logo">
    </div>
    <div class="text-box">
        Sulivan National High School
    </div>
</nav>

<div class="login-box">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="adminId" placeholder="Admin ID" required>

        <div class="password-box">
            <input type="password" name="adminPassword" placeholder="Password" required>
            <span class="eye" id="togglePassword">👁</span>
        </div>

        <button type="submit">Login</button>

        <?php if($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<script>
const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.querySelector("input[name='adminPassword']");

togglePassword.addEventListener("click", () => {
  passwordInput.type = passwordInput.type === "password" ? "text" : "password";
  togglePassword.textContent = passwordInput.type === "password" ? "👁" : "🙈";
});
</script>

</body>
</html>