<?php
include "admin_auth.php";
include "../config/db.php";

/* =====================
   AUTO UPDATE OBJECTIVE STATUS
   ===================== */

$db->query("
UPDATE objectives
SET status =
CASE
    WHEN (
        SELECT AVG((kr.current_value * 100.0)/kr.target_value)
        FROM key_results kr
        WHERE kr.objective_id = objectives.id 
        AND kr.target_value > 0
    ) >= 100 THEN 'Completed'

    WHEN (
        SELECT AVG((kr.current_value * 100.0)/kr.target_value)
        FROM key_results kr
        WHERE kr.objective_id = objectives.id
        AND kr.target_value > 0
    ) > 0 THEN 'Active'

    ELSE 'Not Started'
END
");

/* =====================
   GET ACTIVE OKR CYCLE
   ===================== */

$activeCycle = $db->query("
SELECT * FROM okr_cycles 
WHERE is_active = 1 
LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

$cycleId = $activeCycle ? $activeCycle['id'] : 0;

/* =====================
   BASIC METRICS
   ===================== */

// Total objectives
$totalObj = $db->query("
SELECT COUNT(*) 
FROM objectives
WHERE cycle_id = $cycleId
")->fetchColumn();

// Completed objectives
$completedObj = $db->query("
SELECT COUNT(*) 
FROM objectives 
WHERE status='Completed'
AND cycle_id = $cycleId
")->fetchColumn();

// Total users
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

/* =====================
   AT RISK OBJECTIVES
   ===================== */

$atRisk = $db->query("
SELECT o.title, 
AVG((kr.current_value * 100.0) / kr.target_value) AS progress
FROM objectives o
JOIN key_results kr ON kr.objective_id = o.id
WHERE kr.target_value > 0
AND o.cycle_id = $cycleId
GROUP BY o.id
HAVING progress < 40
")->fetchAll(PDO::FETCH_ASSOC);

/* =====================
   OVERALL PROGRESS
   ===================== */

$overall = $db->query("
SELECT AVG((kr.current_value * 100.0) / kr.target_value)
FROM key_results kr
JOIN objectives o ON kr.objective_id = o.id
WHERE kr.target_value > 0
AND o.cycle_id = $cycleId
")->fetchColumn();

$overall = round($overall ? $overall : 0);

/* =====================
   CURRENT OKRs
   ===================== */

$okrs = $db->query("
SELECT o.title, u.name AS owner, o.status
FROM objectives o
JOIN users u ON o.owner_id = u.id
WHERE o.status != 'Completed'
AND o.cycle_id = $cycleId
")->fetchAll(PDO::FETCH_ASSOC);

/* =====================
   DONUT CHART DATA
   ===================== */

$statusData = $db->query("
SELECT status, COUNT(*) as count
FROM objectives
WHERE cycle_id = $cycleId
GROUP BY status
")->fetchAll(PDO::FETCH_ASSOC);

$statusLabels = [];
$statusCounts = [];

foreach ($statusData as $s) {
    $statusLabels[] = $s['status'];
    $statusCounts[] = $s['count'];
}

/* =====================
   DEPARTMENT PROGRESS
   ===================== */

$deptData = $db->query("
SELECT d.name AS department,
AVG(
CASE 
WHEN kr.target_value > 0 
THEN (kr.current_value * 100.0 / kr.target_value)
ELSE 0
END
) AS progress
FROM departments d
JOIN objectives o ON o.department_id = d.id
JOIN key_results kr ON kr.objective_id = o.id
WHERE o.cycle_id = $cycleId
GROUP BY d.id
")->fetchAll(PDO::FETCH_ASSOC);

$deptNames = [];
$deptProgress = [];

foreach ($deptData as $d) {
    $deptNames[] = $d['department'];
    $deptProgress[] = round($d['progress']);
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f8;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:220px;
background:#1e3a8a;
color:white;
height:100vh;
padding-top:20px;
position:fixed;
}

.sidebar img{
width:140px;
display:block;
margin:auto;
margin-bottom:20px;
}

.sidebar h3{
text-align:center;
}

.sidebar a{
display:block;
padding:12px 20px;
color:white;
text-decoration:none;
}

.sidebar a:hover,
.sidebar a.active{
background:#3b82f6;
}

.logout{
background:#b91c1c;
margin-top:20px;
}

/* MAIN */

.main{
margin-left:220px;
padding:20px;
width:100%;
}

/* CARDS */

.cards{
display:flex;
gap:20px;
margin-bottom:20px;
}

.card{
background:white;
padding:15px;
border-radius:8px;
flex:1;
}

/* TABLE */

table{
border-collapse:collapse;
width:100%;
background:white;
}

th,td{
border:1px solid #ccc;
padding:8px;
}

th{
background:#eee;
}

/* CHARTS */

.charts{
display:flex;
gap:20px;
margin-top:20px;
}

.chart-box{
background:white;
padding:15px;
border-radius:10px;
width:350px;
height:400px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<img src="../assets/logo.png">

<h3>Featech Admin</h3>

<a href="dashboard.php" class="active">
<i class="fa-solid fa-chart-line"></i> Dashboard
</a>

<a href="departments.php">
<i class="fa-solid fa-building"></i> Departments
</a>

<a href="users.php">
<i class="fa-solid fa-users"></i> Users
</a>

<a href="okr_cycles.php">
<i class="fa-solid fa-calendar-check"></i> OKR Cycles
</a>

<a href="objectives.php">
<i class="fa-solid fa-bullseye"></i> Objectives
</a>

<a href="../auth/logout.php" class="logout">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>

<!-- MAIN -->

<div class="main">

<h2>
Admin Dashboard
<?php if($activeCycle): ?>
 — Cycle: <?= htmlspecialchars($activeCycle['title']) ?>
<?php endif; ?>
</h2>

<!-- CARDS -->

<div class="cards">

<div class="card">
<h4>Total Objectives</h4>
<h2><?= $totalObj ?></h2>
</div>

<div class="card">
<h4>Completed Objectives</h4>
<h2><?= $completedObj ?></h2>
</div>

<div class="card">
<h4>Total Users</h4>
<h2><?= $totalUsers ?></h2>
</div>

<div class="card">
<h4>Overall Progress</h4>
<h2><?= $overall ?>%</h2>
</div>

</div>

<!-- CHARTS -->

<div class="charts">

<div class="chart-box">
<h4>Objective Status</h4>
<canvas id="statusChart"></canvas>
</div>

<div class="chart-box">
<h4>Department Progress</h4>
<canvas id="deptChart"></canvas>
</div>

</div>

<hr>

<h3>Active OKRs</h3>

<table>

<tr>
<th>Objective</th>
<th>Owner</th>
<th>Status</th>
</tr>

<?php foreach ($okrs as $o): ?>

<tr>

<td><?= htmlspecialchars($o["title"]) ?></td>

<td><?= htmlspecialchars($o["owner"]) ?></td>

<td style="color:
<?= $o['status']=='Completed' ? '#16a34a' :
($o['status']=='Active' ? '#2563eb' : '#9ca3af') ?>;
font-weight:bold;">

<?= htmlspecialchars($o["status"]) ?>

</td>

</tr>

<?php endforeach; ?>

</table>

<br>

<h3 style="color:#b91c1c;">⚠ At-Risk Objectives (Below 40%)</h3>

<table>

<tr>
<th>Objective</th>
<th>Progress</th>
</tr>

<?php foreach ($atRisk as $r): ?>

<tr>

<td><?= htmlspecialchars($r["title"]) ?></td>

<td><?= round($r["progress"]) ?>%</td>

</tr>

<?php endforeach; ?>

</table>

</div>

<script>

/* DONUT */

new Chart(document.getElementById('statusChart'),{

type:'doughnut',

data:{
labels:<?= json_encode($statusLabels) ?>,
datasets:[{
data:<?= json_encode($statusCounts) ?>,
backgroundColor:['#ff9800','#2196f3','#4caf50']
}]
},

options:{
plugins:{legend:{position:'bottom'}}
}

});

/* BAR */

new Chart(document.getElementById('deptChart'),{

type:'bar',

data:{
labels:<?= json_encode($deptNames) ?>,
datasets:[{
data:<?= json_encode($deptProgress) ?>,
backgroundColor:'#3f51b5'
}]
},

options:{
scales:{
y:{beginAtZero:true,max:100}
},
plugins:{legend:{display:false}}
}

});

</script>

</body>
</html>