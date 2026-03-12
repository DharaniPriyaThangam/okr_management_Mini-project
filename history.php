<?php
include "user_auth.php";
include "../config/db.php";

$user_id = $_SESSION['user_id'];

/* FETCH COMPLETED CYCLES OBJECTIVES */

$history = $db->prepare("
SELECT o.title,
o.status,
c.title AS cycle
FROM objectives o
JOIN okr_cycles c ON o.cycle_id = c.id
WHERE o.owner_id = ?
AND c.is_active = 0
ORDER BY c.id DESC
");

$history->execute([$user_id]);
$history = $history->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>

<title>OKR History</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:Segoe UI, Arial;
background:#f4f7fb;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:230px;
background:#0f172a;
color:white;
height:100vh;
padding-top:25px;
position:fixed;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:14px 22px;
color:white;
text-decoration:none;
font-size:14px;
}

.sidebar a i{
margin-right:10px;
}

.sidebar a:hover{
background:#2563eb;
}

.logout{
background:#dc2626;
margin-top:20px;
}

/* MAIN AREA */

.main{
margin-left:230px;
padding:30px;
width:100%;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.header h1{
font-size:26px;
color:#1e3a8a;
}

/* CARD */

.card{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 6px 16px rgba(0,0,0,0.08);
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

th{
background:#f1f5f9;
font-weight:600;
}

tr:hover{
background:#f9fafb;
}

/* STATUS BADGES */

.status{
padding:5px 10px;
border-radius:6px;
font-size:13px;
font-weight:600;
}

.completed{
background:#dcfce7;
color:#15803d;
}

.incomplete{
background:#fee2e2;
color:#b91c1c;
}

/* BUTTON */

.btn{
display:inline-block;
margin-top:20px;
background:#2563eb;
color:white;
padding:10px 15px;
border-radius:8px;
text-decoration:none;
}

.btn:hover{
background:#1d4ed8;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Featech OKR</h2>

<a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>

<a href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> OKR History</a>

<a href="/okr-systems/auth/logout.php" class="logout">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>
</div>


<!-- MAIN -->

<div class="main">

<div class="header">
<h1>OKR History</h1>
</div>

<div class="card">

<table>

<tr>
<th>Cycle</th>
<th>Objective</th>
<th>Status</th>
</tr>

<?php foreach($history as $h): ?>

<tr>

<td><?= htmlspecialchars($h['cycle']) ?></td>

<td><?= htmlspecialchars($h['title']) ?></td>

<td>

<span class="status <?= $h['status']=='Completed' ? 'completed' : 'incomplete' ?>">

<?= $h['status'] ?>

</span>

</td>

</tr>

<?php endforeach; ?>

</table>

<a class="btn" href="dashboard.php">← Back to Dashboard</a>

</div>

</div>

</body>
</html>