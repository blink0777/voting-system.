<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit();
}

$message = "";

if(isset($_POST['addParty'])){
    $party = trim($_POST['party']);

    if($party != ""){
        $check = $conn->prepare("SELECT id FROM parties WHERE party_name=?");
        $check->bind_param("s",$party);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $message = "Party already exists.";
        }else{
            $stmt = $conn->prepare("INSERT INTO parties(party_name) VALUES(?)");
            $stmt->bind_param("s",$party);
            $stmt->execute();
            $message = "Party registered successfully!";
        }
    }
}

$parties = $conn->query("SELECT * FROM parties ORDER BY party_name");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Party</title>

<style>

body{
margin:0;
font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
background:#f1f5f9;
color:#1f2937;
}

.layout{
display:flex;
min-height:100vh;
}

/* Sidebar */

.sidebar{
width:230px;
background:#0f172a;
color:white;
padding:25px 20px;
display:flex;
flex-direction:column;
}

.sidebar h2{
margin-bottom:25px;
font-size:24px;
}

.nav a{
display:block;
padding:12px;
margin-bottom:10px;
color:#cbd5e1;
text-decoration:none;
border-radius:6px;
font-weight:600;
}

.nav a:hover{
background:#1e293b;
color:white;
}

/* Content */

.content{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

/* Card */

.card{
background:white;
padding:45px;
border-radius:12px;
width:650px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.card h2{
text-align:center;
margin-bottom:25px;
font-size:30px;
color:#0f172a;
}

/* Form */

form{
margin-top:20px;
}

input{
width:100%;
padding:14px;
margin-top:10px;
margin-bottom:18px;
border:1px solid #cbd5e1;
border-radius:8px;
font-size:16px;
box-sizing:border-box;
}

button{
width:100%;
padding:14px;
background:#0f172a;
color:white;
border:none;
border-radius:8px;
font-size:17px;
font-weight:600;
cursor:pointer;
transition:0.2s;
box-sizing:border-box;
}

button:hover{
background:#1e293b;
}

/* Table */

table{
width:100%;
margin-top:30px;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #e2e8f0;
text-align:left;
}

th{
background:#f8fafc;
}

.message{
text-align:center;
margin-bottom:15px;
font-weight:600;
color:#16a34a;
}

</style>
</head>

<body>

<div class="layout">

<!-- Sidebar -->
<aside class="sidebar">

<h2>Admin Portal</h2>

<div class="nav">
<a href="admin-dashboard.php">Dashboard</a>
<a href="admin-login.php">Logout</a>
</div>

</aside>

<!-- Content -->
<main class="content">

<div class="card">

<h2>Register Party</h2>

<?php if($message!=""): ?>
<div class="message"><?= $message ?></div>
<?php endif; ?>

<form method="POST">

<input type="text" name="party" placeholder="Enter Party Name" required>

<button name="addParty">Register Party</button>

</form>

<h3 style="margin-top:35px;">Registered Parties</h3>

<table>

<tr>
<th>ID</th>
<th>Party Name</th>
</tr>

<?php while($p=$parties->fetch_assoc()): ?>

<tr>
<td><?= $p['id'] ?></td>
<td><?= htmlspecialchars($p['party_name']); ?></td>
</tr>

<?php endwhile; ?>

</table>

</div>

</main>

</div>

</body>
</html>