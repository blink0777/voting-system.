<?php
session_start();
include "db_connect.php";

ini_set('display_errors',1);
error_reporting(E_ALL);

/* ================= AUTH ================= */
if(!isset($_SESSION['student'])){
    header("Location: index.php");
    exit();
}

$voter_id = is_array($_SESSION['student']) ? $_SESSION['student']['id'] : $_SESSION['student'];
$student_name = $_SESSION['student_name'] ?? "Student";

/* ================= CURRENT ELECTION ================= */
$currentElection = $conn->query("SELECT * FROM elections WHERE status='open' ORDER BY id DESC LIMIT 1")->fetch_assoc();
$election_id = $currentElection['id'] ?? null;

/* ================= CHECK IF ALREADY VOTED ================= */
$hasVoted = false;

if($election_id){
    $stmt = $conn->prepare("SELECT id FROM votes WHERE voter_id=? AND election_id=? LIMIT 1");
    $stmt->bind_param("ii",$voter_id,$election_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $hasVoted = $result->num_rows > 0;
}

/* ================= SUBMIT VOTE ================= */
if($_SERVER['REQUEST_METHOD']=="POST" && !$hasVoted && $election_id){

    foreach($_POST['votes'] as $position_id=>$candidate_id){

        $stmt = $conn->prepare("
        INSERT INTO votes (election_id,position_id,candidate_id,voter_id)
        VALUES (?,?,?,?)
        ");

        $stmt->bind_param("iiii",$election_id,$position_id,$candidate_id,$voter_id);
        $stmt->execute();
    }

    $hasVoted = true;
}

/* ================= FETCH CANDIDATES ================= */
$candidatesByPosition = [];

if($election_id){

$positions = $conn->query("SELECT * FROM positions ORDER BY id ASC");

while($p = $positions->fetch_assoc()){

$pos_id = $p['id'];

$candidates = $conn->query("
SELECT * FROM candidates
WHERE position_id=$pos_id AND election_id=$election_id
");

$candidatesByPosition[$pos_id] = [
"position"=>$p['position_name'],
"candidates"=>$candidates->fetch_all(MYSQLI_ASSOC)
];

}

}

/* ================= VOTE RECEIPT ================= */
$myVotes = [];

if($hasVoted && $election_id){

$stmt = $conn->prepare("
SELECT p.position_name, c.candidate_name, c.party
FROM votes v
JOIN candidates c ON v.candidate_id = c.id
JOIN positions p ON v.position_id = p.id
WHERE v.voter_id=? AND v.election_id=?
");

$stmt->bind_param("ii",$voter_id,$election_id);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
$myVotes[] = $row;
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Voting Portal</title>

<style>

body{
margin:0;
font-family:Segoe UI;
background:#f8fafc;
}

.layout{
display:flex;
min-height:100vh;
}

.sidebar{
width:220px;
background:#0f172a;
color:white;
padding:25px;
}

.sidebar p{
color:#94a3b8;
}

.nav a{
display:block;
padding:10px;
color:#cbd5e1;
text-decoration:none;
margin-bottom:8px;
border-radius:6px;
}

.nav a:hover,
.nav a.active{
background:#6b7280;
color:white;
}

.content{
flex:1;
padding:30px;
background:white;
}

.vote-card{
border:1px solid #e2e8f0;
padding:20px;
margin-bottom:20px;
border-radius:10px;
background:#f1f5f9;
}

.candidate-row{
display:flex;
flex-wrap:wrap;
gap:15px;
}

.candidate-card{
display:flex;
align-items:center;
gap:10px;
border:1px solid #cbd5e1;
padding:10px;
border-radius:8px;
cursor:pointer;
background:white;
}

.candidate-card img{
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
}

.candidate-card input{
accent-color:black;
}

.btn{
background:black;
color:white;
padding:10px 20px;
border:none;
border-radius:8px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:10px;
border-bottom:1px solid #e5e7eb;
}

th{
background:#0f172a;
color:white;
}

.message{
text-align:center;
padding:40px;
border:1px solid #cbd5e1;
border-radius:12px;
background:#f1f5f9;
max-width:600px;
margin:auto;
}

</style>

</head>

<body>

<div class="layout">

<aside class="sidebar">

<h2>Welcome</h2>
<p><?=htmlspecialchars($student_name)?></p>

<div class="nav">

<a href="#" class="active" onclick="showSection('vote',this)">Vote</a>
<a href="#" onclick="showSection('receipt',this)">Vote Receipt</a>
<a href="index.php">Logout</a>

</div>

</aside>

<main class="content">

<!-- VOTE -->

<section id="vote">

<?php if(!$currentElection): ?>

<div class="message">
<h2>No Active Election</h2>
<p>Please wait for the administrator to start voting.</p>
</div>

<?php elseif($hasVoted): ?>

<div class="message">
<h2>Thank You for Voting</h2>
<p>You already submitted your vote.</p>
</div>

<?php else: ?>

<form method="POST">

<h3><?=$currentElection['title']?></h3>

<?php foreach($candidatesByPosition as $pos_id=>$pos): ?>

<div class="vote-card">

<h4><?=$pos['position']?></h4>

<div class="candidate-row">

<?php foreach($pos['candidates'] as $candidate): ?>

<label class="candidate-card">

<input type="radio" name="votes[<?=$pos_id?>]" value="<?=$candidate['id']?>" required>

<img src="<?=!empty($candidate['img'])?$candidate['img']:'https://via.placeholder.com/50'?>">

<div>

<?=$candidate['candidate_name']?><br>
<small><?=$candidate['party']?></small>

</div>

</label>

<?php endforeach; ?>

</div>

</div>

<?php endforeach; ?>

<button class="btn">Submit Vote</button>

</form>

<?php endif; ?>

</section>


<!-- VOTE RECEIPT -->

<section id="receipt" style="display:none">

<h3>Your Vote Receipt</h3>

<?php if(!$hasVoted): ?>

<div class="message">
<h2>No Vote Yet</h2>
<p>You have not submitted your vote.</p>
</div>

<?php else: ?>

<table>

<tr>
<th>Position</th>
<th>Candidate</th>
<th>Party</th>
</tr>

<?php foreach($myVotes as $vote): ?>

<tr>

<td><?=$vote['position_name']?></td>
<td><?=$vote['candidate_name']?></td>
<td><?=$vote['party']?></td>

</tr>

<?php endforeach; ?>

</table>

<?php endif; ?>

</section>

</main>

</div>

<script>

function showSection(id,el){

document.querySelectorAll("section").forEach(s=>s.style.display="none");

document.getElementById(id).style.display="block";

document.querySelectorAll(".nav a").forEach(a=>a.classList.remove("active"));

el.classList.add("active");

}

</script>

</body>
</html>