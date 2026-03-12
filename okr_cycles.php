<?php
include "admin_auth.php";
include "../config/db.php";
// Automatically close expired cycles
$db->exec("
    UPDATE okr_cycles 
    SET is_active = 0 
    WHERE end_date < DATE('now')
");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $start = $_POST["start_date"];
    $end = $_POST["end_date"];

    // Deactivate previous cycle
    $db->exec("UPDATE okr_cycles SET is_active = 0");

    // Insert new active cycle
    $stmt = $db->prepare("
        INSERT INTO okr_cycles (title,start_date,end_date,is_active)
        VALUES (?,?,?,1)
    ");
    $stmt->execute([$title,$start,$end]);

    $message = "New OKR cycle created successfully!";
}

$cycles = $db->query("SELECT * FROM okr_cycles ORDER BY id DESC")
             ->fetchAll(PDO::FETCH_ASSOC);

$totalCycles = count($cycles);
$activeCycle = $db->query("SELECT COUNT(*) FROM okr_cycles WHERE is_active=1")
                  ->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>OKR Cycles</title>

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:#f1f5fb;
    padding:30px;
}

.container{
    max-width:1100px;
    margin:auto;
}

.header{
    margin-bottom:25px;
}

.header h2{
    color:#0d3b66;
}

/* cards */

.card{
    background:white;
    padding:22px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(13,59,102,0.08);
    margin-bottom:25px;
}

/* stats */

.stats{
    display:flex;
    gap:20px;
}

.stat-box{
    flex:1;
    background:linear-gradient(135deg,#0d3b66,#1e5fa8);
    color:white;
    padding:22px;
    border-radius:14px;
    text-align:center;
}

.stat-box h3{
    font-size:26px;
}

/* form */

.form-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr auto;
    gap:10px;
}

input{
    padding:9px;
    border-radius:6px;
    border:1px solid #ccd6e0;
}

input:focus{
    border-color:#1e5fa8;
    outline:none;
}

/* button */

button{
    background:#1e5fa8;
    color:white;
    border:none;
    padding:9px 14px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#164a84;
}

/* table */

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d3b66;
    color:white;
    padding:12px;
    text-align:left;
}

td{
    padding:10px;
    border-bottom:1px solid #e0e6ed;
}

tr:hover{
    background:#f0f6ff;
}

/* status badges */

.badge{
    padding:5px 10px;
    border-radius:12px;
    font-size:12px;
    font-weight:600;
}

.active{
    background:#d4edda;
    color:#155724;
}

.closed{
    background:#f8d7da;
    color:#721c24;
}

/* message */

.success{
    background:#e6f0ff;
    padding:10px;
    border-left:4px solid #1e5fa8;
    margin-bottom:15px;
    border-radius:6px;
}

.back{
    text-decoration:none;
    color:#1e5fa8;
}

</style>
</head>

<body>

<div class="container">

<div class="header">
<h2>OKR Cycles Management</h2>
</div>

<?php if($message): ?>
<div class="success"><?= $message ?></div>
<?php endif; ?>

<!-- STATS -->

<div class="stats">

<div class="stat-box">
<h3><?= $totalCycles ?></h3>
<p>Total Cycles</p>
</div>

<div class="stat-box">
<h3><?= $activeCycle ?></h3>
<p>Active Cycle</p>
</div>

</div>

<br>

<!-- CREATE CYCLE -->

<div class="card">

<form method="post" class="form-grid">

<input name="title" placeholder="Q1 2025" required>

<input type="date" name="start_date" required>

<input type="date" name="end_date" required>

<button>Create Cycle</button>

</form>

</div>

<!-- TABLE -->

<div class="card">

<table>

<tr>
<th>Title</th>
<th>Start Date</th>
<th>End Date</th>
<th>Status</th>
</tr>

<?php foreach ($cycles as $c): ?>

<tr>

<td><?= htmlspecialchars($c["title"]) ?></td>

<td><?= $c["start_date"] ?></td>

<td><?= $c["end_date"] ?></td>

<td>
<?php if($c["is_active"]): ?>
<span class="badge active">Active</span>
<?php else: ?>
<span class="badge closed">Closed</span>
<?php endif; ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>