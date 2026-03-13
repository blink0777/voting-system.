<?php
session_start();
include "db_connect.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

/* ================= AUTH ================= */
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

/* ================= CREATE NEW ELECTION ================= */
if (isset($_POST['createElection'])) {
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

/* ================= CURRENT ELECTION ================= */
$currentElection = $conn->query("SELECT * FROM elections ORDER BY id DESC LIMIT 1")->fetch_assoc();
if (!$currentElection) die("No election found.");
$selectedElection = $currentElection['id'];
$votingStatus = $currentElection['status'];

/* ================= TOGGLE VOTING ================= */
if (isset($_GET['toggle'])) {
    $newStatus = ($votingStatus === 'open') ? 'closed' : 'open';
    $conn->query("UPDATE elections SET status='$newStatus' WHERE id=$selectedElection");
    header("Location: admin-dashboard.php");
    exit();
}

/* ================= DELETE / VERIFY ================= */
if (isset($_GET['deleteCandidate'])) {
    $id = intval($_GET['deleteCandidate']);
    $conn->query("DELETE FROM candidates WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit();
}
if (isset($_GET['verifyVoter'])) {
    $id = intval($_GET['verifyVoter']);
    $conn->query("UPDATE voters SET verified=1 WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit();
}
if (isset($_GET['deleteVoter'])) {
    $id = intval($_GET['deleteVoter']);
    $conn->query("DELETE FROM voters WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit();
}

/* ================= FETCH CANDIDATES ================= */
$candidates = $conn->query("
    SELECT c.*, p.position_name
    FROM candidates c
    JOIN positions p ON c.position_id = p.id
    WHERE c.election_id = $selectedElection
    ORDER BY c.id DESC
");

/* ================= FETCH VOTERS WITH STATUS ================= */
$voters = $conn->query("
    SELECT v.*, 
    CASE WHEN COUNT(vt.id) > 0 THEN 1 ELSE 0 END AS hasVoted
    FROM voters v
    LEFT JOIN votes vt 
    ON v.id = vt.voter_id AND vt.election_id = $selectedElection
    GROUP BY v.id
    ORDER BY v.id DESC
");

/* ================= DASHBOARD STATS ================= */
$totalVoters = $conn->query("SELECT COUNT(id) as total FROM voters")->fetch_assoc()['total'];
$verifiedVoters = $conn->query("SELECT COUNT(id) as total FROM voters WHERE verified=1")->fetch_assoc()['total'];
$unverifiedVoters = $conn->query("SELECT COUNT(id) as total FROM voters WHERE verified=0")->fetch_assoc()['total'];

/* ================= TURNOUT ================= */
$votedCount = $conn->query("
    SELECT COUNT(DISTINCT voter_id) as total 
    FROM votes 
    WHERE election_id=$selectedElection
")->fetch_assoc()['total'];
$turnout = ($totalVoters > 0) ? round(($votedCount / $totalVoters) * 100,2) : 0;

/* ================= LIVE VOTES ================= */
$voteCounts = $conn->query("
    SELECT p.position_name, c.candidate_name, COUNT(v.id) AS votes
    FROM candidates c
    LEFT JOIN votes v ON c.id = v.candidate_id
    JOIN positions p ON c.position_id = p.id
    WHERE c.election_id = $selectedElection
    GROUP BY c.id
    ORDER BY p.id
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Portal – Voting System</title>
<style>
/* ================= GLOBAL ================= */
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8fafc;
    color: #1f2937;
}
.layout { display: flex; min-height: 100vh; }

/* ================= SIDEBAR ================= */
.sidebar {
    width: 220px;
    background: #0f172a;
    color: white;
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
}
.sidebar h2 { font-weight:700; font-size:22px; margin:0 0 5px 0; }
.sidebar .nav a { display:block; padding:12px 15px; margin-bottom:10px; color:#cbd5e1; font-weight:600; font-size:15px; border-radius:6px; text-decoration:none; }
.sidebar .nav a:hover, .sidebar .nav a.active { background:#6b7280; color:white; }

/* ================= CONTENT ================= */
.content { flex-grow:1; padding:30px 40px; overflow-y:auto; }

/* ================= HEADINGS ================= */
h3 { font-weight:700; color:#0f172a; margin-bottom:20px; border-bottom:2px solid #e2e8f0; padding-bottom:8px; }
h4 { font-weight:600; color:#1e293b; margin-bottom:15px; }

/* ================= BUTTONS ================= */
.btn {
    background-color:black;
    color:white;
    border:none;
    padding:10px 18px;
    font-weight:600;
    font-size:15px;
    border-radius:8px;
    cursor:pointer;
    transition: background 0.2s;
    text-decoration:none;
    display:inline-block;
}
.btn:hover { background-color:#333; }
.btn-secondary { background-color:#64748b; }
.btn-secondary:hover { background-color:#4b5563; }
.btn-danger { background-color:#dc2626; }
.btn-danger:hover { background-color:#b91c1c; }

/* ================= TABLES ================= */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    background:#fff;
    border-radius:10px;
    overflow:visible;
}
th, td { padding:12px 15px; text-align:left; font-size:15px; color:#334155; }
th { background:#0f172a; color:white; font-weight:700; }
tr:nth-child(even) { background:#f8fafc; }

/* ================= AVATARS ================= */
.avatar { width:50px; height:50px; border-radius:50%; object-fit:cover; }

/* ================= STATUS MESSAGE ================= */
.status { margin-bottom:15px; padding:15px 20px; border-radius:10px; background:#f1f5f9; border:1px solid #cbd5e1; font-weight:600; color:#0f172a; }

/* ================= DROPDOWNS ================= */
.dropdown { position: relative; display:inline-block; cursor:pointer; user-select:none; }
.dropdown-arrow::after { content:"▼"; margin-left:5px; font-size:0.7em; }
.dropdown-content{
    display:none;
    position:absolute;
    background:#1f2937;
    color:white;
    border-radius:6px;
    min-width:70px;
    z-index:9999;
};
}
.dropdown-content div { padding:6px 10px; cursor:pointer; }
.dropdown-content div:hover { background:#111827; }
.dropdown.show .dropdown-content { display:block; }

/* ================= REMOVE CARD EFFECT FOR TABLE SECTIONS ================= */
.section { margin-bottom:25px; padding:0; box-shadow:none; background:none; border-radius:0; }

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
    .layout{flex-direction:column;}
    .sidebar{width:100%; padding:15px 20px;}
    .content{padding:20px;}
}
</style>
</head>
<body>
<div class="layout">
<aside class="sidebar">
<h2>Admin Portal</h2>
<div class="nav">
<a href="#" class="active" onclick="showSection('candidates',this)">Candidates</a>
<a href="#" onclick="showSection('voters',this)">Students</a>
<a href="#" onclick="showSection('reports',this)">Reports</a>
<a href="register-party.php">Register Party</a>
<a href="admin-login.php">Logout</a>
</div>
</aside>

<main class="content">

<!-- ================= CANDIDATES ================= -->
<section id="candidates" class="section">
<h3>Candidate Management</h3>
<div class="status <?= ($votingStatus==='open')?'open':'closed'; ?>">
Current Election: <?= htmlspecialchars($currentElection['title']); ?><br>
Voting is <?= strtoupper($votingStatus); ?>
</div>
<div style="margin:15px 0;">

<?php if($votingStatus==='closed'): ?>
<a href="add-candidate.php" class="btn">Add Candidate</a>
<?php else: ?>
<button class="btn" style="background:#9ca3af; cursor:not-allowed;" disabled>
Add Candidate (Voting Started)
</button>
<?php endif; ?>

<a href="?toggle=1" class="btn btn-secondary">
<?= ($votingStatus==='open')?'End Voting':'Start Voting'; ?>
</a>

</div>
<?php if($votingStatus==='closed'): ?>
<h4>Create New Election</h4>
<form method="POST" style="display:flex; gap:10px; flex-wrap:wrap;">
<input type="text" name="title" placeholder="Election Title" required>
<input type="text" name="school_year" placeholder="School Year" required>
<button type="submit" name="createElection" class="btn">Create Election</button>
</form>
<?php endif; ?>

<table>
<tr><th>Image</th><th>Position</th><th>Name</th><th>Party</th><th>Action</th></tr>
<?php while($c=$candidates->fetch_assoc()): ?>
<tr>
<td><img class="avatar" src="<?= !empty($c['img'])?$c['img']:'https://via.placeholder.com/80'; ?>"></td>
<td><?= htmlspecialchars($c['position_name']); ?></td>
<td><?= htmlspecialchars($c['candidate_name']); ?></td>
<td><?= htmlspecialchars($c['party']); ?></td>
<td>
<a href="edit-candidate.php?id=<?= $c['id']; ?>" class="btn">Edit</a>
<a href="?deleteCandidate=<?= $c['id']; ?>" class="btn btn-danger">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- ================= VOTERS ================= -->
<section id="voters" class="section" style="display:none;">
<h3>Voter Management</h3>
<table>
<tr>
<th>Name</th>
<th>
<div class="dropdown" onclick="this.classList.toggle('show')">
<span class="dropdown-arrow">Grade</span>
<div class="dropdown-content">
<div onclick="filterTable('grade','7',event)">7</div>
<div onclick="filterTable('grade','8',event)">8</div>
<div onclick="filterTable('grade','9',event)">9</div>
<div onclick="filterTable('grade','10',event)">10</div>
<div onclick="filterTable('grade','11',event)">11</div>
<div onclick="filterTable('grade','12',event)">12</div>
<div onclick="filterTable('grade','',event)">All</div>
</div>
</div>
</th>
<th>Section</th><th>Student ID</th><th>Verified</th>
<th>
<div class="dropdown" onclick="this.classList.toggle('show')">
<span class="dropdown-arrow">Voted</span>
<div class="dropdown-content">
<div onclick="filterTable('voted','Yes',event)">Yes</div>
<div onclick="filterTable('voted','No',event)">No</div>
<div onclick="filterTable('voted','',event)">All</div>
</div>
</div>
</th>
<th>Action</th>
</tr>

<?php while($v=$voters->fetch_assoc()): ?>
<tr data-grade="<?= $v['grade']; ?>" data-voted="<?= $v['hasVoted']?'Yes':'No'; ?>">

<td><?= htmlspecialchars($v['name']); ?></td>
<td><?= htmlspecialchars($v['grade']); ?></td>
<td><?= htmlspecialchars($v['section']); ?></td>
<td><?= htmlspecialchars($v['student_id']); ?></td>
<td><?= $v['verified']?'Yes':'No'; ?></td>
<td><?= $v['hasVoted']?'Yes':'No'; ?></td>
<td>
<?php if(!$v['verified']): ?><a href="?verifyVoter=<?= $v['id']; ?>" class="btn">Verify</a><?php endif; ?>
<a href="edit-voter.php?id=<?= $v['id']; ?>" class="btn">Edit</a>
<a href="?deleteVoter=<?= $v['id']; ?>" class="btn btn-danger">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- ================= REPORTS ================= -->
<section id="reports" class="section" style="display:none;">
<h3>Reports</h3>
<h4>Voter Turnout</h4>
<table>
<tr><th>Total Voters</th><th>Voted</th><th>Turnout %</th></tr>
<tr><td><?= $totalVoters ?></td><td><?= $votedCount ?></td><td><?= $turnout ?>%</td></tr>
</table>

<?php if($votingStatus==='open'): ?>
<h4>Live Vote Count</h4>
<table>
<tr><th>Position</th><th>Candidate</th><th>Votes</th></tr>
<?php while($vc=$voteCounts->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($vc['position_name']); ?></td>
<td><?= htmlspecialchars($vc['candidate_name']); ?></td>
<td><?= $vc['votes']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>

<h3 style="margin-top:30px;">Election History</h3>
<form method="GET">
<select name="election_id" onchange="this.form.submit()">
<option value="">Select Election</option>
<?php
$allElections = $conn->query("SELECT * FROM elections ORDER BY id DESC");
while($e=$allElections->fetch_assoc()):
?>
<option value="<?= $e['id']; ?>" <?= (isset($_GET['election_id']) && $_GET['election_id']==$e['id'])?'selected':'';?>>
<?= htmlspecialchars($e['title'].' ('.$e['school_year'].')'); ?>
</option>
<?php endwhile; ?>
</select>
</form>

<?php
if(isset($_GET['election_id'])){
    $eid=intval($_GET['election_id']);
    $statusCheck = $conn->query("SELECT status FROM elections WHERE id=$eid")->fetch_assoc();
    if($statusCheck['status'] === 'closed'){
        $allCandidates = $conn->query("
            SELECT p.position_name, c.candidate_name, COUNT(v.id) as votes
            FROM candidates c
            LEFT JOIN votes v ON c.id = v.candidate_id
            JOIN positions p ON c.position_id = p.id
            WHERE c.election_id=$eid
            GROUP BY c.id
            ORDER BY p.id, votes DESC
        ");
        if($allCandidates->num_rows>0):
?>
<table>
<tr><th>Position</th><th>Candidate</th><th>Votes</th></tr>
<?php while($row=$allCandidates->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['position_name']); ?></td>
<td><?= htmlspecialchars($row['candidate_name']); ?></td>
<td><?= $row['votes']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php
        endif;
    } else {
        echo "<p style='margin-top:15px;font-weight:600;color:#dc2626;'>Results will appear once the election has ended.</p>";
    }
}
?>
</section>
</main>
</div>

<script>
function showSection(id,el){
document.querySelectorAll('.section').forEach(s=>s.style.display='none');
document.getElementById(id).style.display='block';
document.querySelectorAll('.nav a').forEach(a=>a.classList.remove('active'));
el.classList.add('active');
}

let gradeFilter="";
let votedFilter="";
function filterTable(type,value,event){
if(event) event.stopPropagation();
if(type==="grade"){gradeFilter=value;}
if(type==="voted"){votedFilter=value;}
let rows=document.querySelectorAll("#voters table tr[data-grade]");
rows.forEach(row=>{
let grade=row.getAttribute('data-grade');
let voted=row.getAttribute('data-voted');
let gradeMatch=(gradeFilter==="" || grade===gradeFilter);
let votedMatch=(votedFilter==="" || voted===votedFilter);
row.style.display=(gradeMatch && votedMatch) ? "" : "none";
});
document.querySelectorAll('.dropdown').forEach(d=>{ d.classList.remove('show'); });
}

document.addEventListener('click',function(e){
document.querySelectorAll('.dropdown').forEach(d=>{
if(!d.contains(e.target)){
d.classList.remove('show');
}
});
});
</script>
</body>
</html>