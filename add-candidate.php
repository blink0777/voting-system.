<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit();
}

/* ===== GET CURRENT ELECTION ===== */
$currentElection = $conn->query("SELECT * FROM elections ORDER BY id DESC LIMIT 1")->fetch_assoc();
if(!$currentElection){
    die("No election found.");
}

$election_id = $currentElection['id'];
$votingStatus = $currentElection['status'];

/* ===== BLOCK ADDING IF VOTING IS OPEN ===== */
if($votingStatus === 'open'){
    die("Voting has already started. You cannot add candidates.");
}

/* ===== GET REGISTERED PARTIES ===== */
$parties = $conn->query("SELECT * FROM parties ORDER BY party_name ASC");

/* ===== GET POSITIONS ===== */
$positions = $conn->query("SELECT * FROM positions ORDER BY id");

/* ===== FETCH TAKEN POSITIONS FOR EACH PARTY ===== */
$takenPositions = [];
$candidatesAll = $conn->query("SELECT party, position_id FROM candidates WHERE election_id=$election_id");
while($row = $candidatesAll->fetch_assoc()){
    $takenPositions[$row['party']][] = intval($row['position_id']);
}

/* ===== HANDLE FORM SUBMISSION ===== */
if(isset($_POST['addCandidate'])){
    $name = trim($_POST['name']);
    $party = $_POST['party'];
    $position = intval($_POST['position']);

    /* ===== VALIDATE AGAIN SERVER-SIDE ===== */
    if(isset($takenPositions[$party]) && in_array($position, $takenPositions[$party])){
        die("This party already has a candidate for this position.");
    }

    /* ===== IMAGE UPLOAD ===== */
    $image = "";
    if(!empty($_FILES['image']['name'])){
        $target = "uploads/".time()."_".basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'],$target);
        $image = $target;
    }

    /* ===== INSERT CANDIDATE ===== */
    $stmt = $conn->prepare("INSERT INTO candidates(candidate_name,party,position_id,img,election_id) VALUES(?,?,?,?,?)");
    $stmt->bind_param("ssisi",$name,$party,$position,$image,$election_id);
    $stmt->execute();

    header("Location: admin-dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Candidate – Admin</title>
<style>
body{margin:0;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#f1f5f9;color:#1f2937;}
.layout{display:flex;min-height:100vh;}
.sidebar{width:220px;background:#0f172a;color:white;padding:25px 20px;display:flex;flex-direction:column;}
.sidebar h2{margin-bottom:20px;font-size:22px;}
.nav a{display:block;padding:12px;margin-bottom:10px;color:#cbd5e1;font-weight:600;text-decoration:none;border-radius:6px;}
.nav a:hover{background:#6b7280;color:white;}
.content{flex:1;display:flex;justify-content:center;align-items:center;padding:40px;}
.card{background:white;padding:40px 50px;border-radius:12px;max-width:550px;width:100%;box-shadow:0 8px 25px rgba(0,0,0,0.15);}
.card h3{text-align:center;margin-bottom:30px;font-size:28px;color:#0f172a;}
input, select{width:100%;padding:14px;margin-bottom:20px;border:1px solid #cbd5e1;border-radius:8px;font-size:16px;}
input[type="file"]{padding:8px;}
.btn{width:100%;background:#0f172a;color:white;border:none;padding:14px;font-size:18px;font-weight:600;border-radius:8px;cursor:pointer;transition: background 0.2s;}
.btn:hover{background:#1e293b;}
option[disabled]{color:#999;}
@media(max-width:700px){.card{padding:30px 20px;}.sidebar{width:100%;padding:15px;}.content{padding:20px;}}
</style>
</head>
<body>

<div class="layout">
<aside class="sidebar">
<h2>Admin Portal</h2>
<div class="nav">
<a href="admin-dashboard.php">Dashboard</a>
<a href="register-party.php">Register Party</a>
<a href="admin-login.php">Logout</a>
</div>
</aside>

<main class="content">
<div class="card">
<h3>Add Candidate</h3>

<form method="POST" enctype="multipart/form-data">

<label>Candidate Name</label>
<input type="text" name="name" required>

<label>Party</label>
<select name="party" id="partySelect" required>
<option value="">-- Select Party --</option>
<?php while($p=$parties->fetch_assoc()): ?>
<option value="<?= htmlspecialchars($p['party_name']); ?>"><?= htmlspecialchars($p['party_name']); ?></option>
<?php endwhile; ?>
</select>

<label>Position</label>
<select name="position" id="positionSelect" required>
<option value="">-- Select Position --</option>
<?php
$positions->data_seek(0);
while($pos=$positions->fetch_assoc()):
?>
<option value="<?= $pos['id']; ?>"><?= htmlspecialchars($pos['position_name']); ?></option>
<?php endwhile; ?>
</select>

<label>Image</label>
<input type="file" name="image">

<button class="btn" name="addCandidate">Add Candidate</button>
</form>
</div>
</main>
</div>

<script>
// Taken positions from PHP
const takenPositions = <?php echo json_encode($takenPositions); ?>;
const partySelect = document.getElementById('partySelect');
const positionSelect = document.getElementById('positionSelect');

function updatePositions() {
    const party = partySelect.value;

    Array.from(positionSelect.options).forEach(opt => {
        if(opt.value === '') return;
        const posId = parseInt(opt.value);

        if(takenPositions[party] && takenPositions[party].includes(posId)){
            opt.disabled = true;
            opt.textContent = opt.textContent + " (Already Taken)";
        } else {
            opt.disabled = false;
            opt.textContent = opt.textContent.replace(" (Already Taken)","");
        }
    });
}

partySelect.addEventListener('change', updatePositions);
</script>

</body>
</html>