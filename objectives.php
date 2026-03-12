<?php
include "admin_auth.php";
include "../config/db.php";

// Fetch active OKR cycle
$activeCycle = $db->query("SELECT * FROM okr_cycles WHERE is_active = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);

if (!$activeCycle) {
?>
<!DOCTYPE html>
<html>
<head>

<title>No Active OKR Cycle</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fb;
font-family:Segoe UI;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
width:450px;
border:none;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.header{
background:#0d6efd;
color:white;
padding:15px;
font-size:20px;
font-weight:600;
border-radius:10px 10px 0 0;
text-align:center;
}

.card-body{
text-align:center;
padding:30px;
}

</style>

</head>

<body>

<div class="card">

<div class="header">
Featech OKR Management
</div>

<div class="card-body">

<h5 class="mb-3">No Active OKR Cycle</h5>

<p class="text-muted">
You must create an OKR cycle before adding objectives.
</p>

<a href="okr_cycles.php" class="btn btn-primary">
Create OKR Cycle
</a>

<br><br>

<a href="dashboard.php" class="btn btn-outline-secondary">
Back to Dashboard
</a>

</div>

</div>

</body>
</html>
<?php
exit;
}

// Handle new objective creation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_objective'])) {

$title = $_POST["title"];
$desc = $_POST["description"];
$owner = $_POST["owner_id"];
$dept = $_POST["department_id"];
$status = "Not Started";

$stmt = $db->prepare("
INSERT INTO objectives 
(title,description,owner_id,department_id,cycle_id,status)
VALUES (?,?,?,?,?,?)
");

$stmt->execute([$title,$desc,$owner,$dept,$activeCycle["id"],$status]);

header("Location: objectives.php");
exit;
}

// Fetch users
$users = $db->query("
SELECT users.*, departments.name AS dept 
FROM users 
JOIN departments ON users.department_id = departments.id
WHERE users.role='user'
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch departments
$departments = $db->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);

// Fetch objectives
$objectives = $db->query("
SELECT o.*, u.name AS owner, d.name AS dept 
FROM objectives o
JOIN users u ON o.owner_id = u.id
JOIN departments d ON o.department_id = d.id
WHERE o.cycle_id = ".$activeCycle['id']."
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

<title>Objectives</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fb;
font-family:Segoe UI;
}

.header{
background:#0d6efd;
color:white;
padding:18px 30px;
font-size:22px;
font-weight:600;
}

.container-box{
padding:30px;
}

.card{
border:none;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.table thead{
background:#0d6efd;
color:white;
}

.btn-primary{
background:#0d6efd;
border:none;
}

.btn-primary:hover{
background:#0b5ed7;
}

.badge-status{
font-size:13px;
padding:6px 10px;
}

</style>

</head>

<body>

<div class="header">
Featech OKR Management • Objectives
</div>

<div class="container container-box">

<!-- Create Objective -->

<div class="card mb-4">

<div class="card-header bg-primary text-white">
Create New Objective (Cycle: <?= $activeCycle["title"] ?>)
</div>

<div class="card-body">

<form method="post">

<div class="row mb-3">

<div class="col-md-6">
<label class="form-label">Objective Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="col-md-6">
<label class="form-label">Department</label>

<select name="department_id" id="deptSelect" class="form-select" required>

<option value="">Select Department</option>

<?php foreach ($departments as $d): ?>

<option value="<?= $d['id'] ?>">
<?= $d['name'] ?>
</option>

<?php endforeach; ?>

</select>

</div>

</div>

<div class="mb-3">

<label class="form-label">Description</label>

<textarea name="description" class="form-control" rows="3"></textarea>

</div>

<div class="row mb-3">

<div class="col-md-6">

<label class="form-label">Owner</label>

<select name="owner_id" id="ownerSelect" class="form-select" required>

<option value="">Select Owner</option>

<?php foreach ($users as $u): ?>

<option value="<?= $u['id'] ?>" data-dept="<?= $u['department_id'] ?>">

<?= $u['name'] ?> (<?= $u['dept'] ?>)

</option>

<?php endforeach; ?>

</select>

</div>

</div>

<button type="submit" name="create_objective" class="btn btn-primary">
Create Objective
</button>

</form>

</div>

</div>

<!-- Objectives Table -->

<div class="card">

<div class="card-header bg-primary text-white">
Objectives List
</div>

<div class="card-body">

<table class="table table-hover">

<thead>

<tr>

<th>Objective</th>
<th>Owner</th>
<th>Department</th>
<th>Status</th>
<th>Key Results</th>

</tr>

</thead>

<tbody>

<?php foreach ($objectives as $o): ?>

<tr>

<td><?= $o["title"] ?></td>

<td><?= $o["owner"] ?></td>

<td><?= $o["dept"] ?></td>

<td>

<?php

$status = $o["status"];

$color = "secondary";

if($status=="In Progress") $color="primary";
if($status=="Completed") $color="success";
if($status=="At Risk") $color="warning";

?>

<span class="badge bg-<?= $color ?> badge-status">
<?= $status ?>
</span>

</td>

<td>

<a href="key_results.php?objective_id=<?= $o['id'] ?>" class="btn btn-sm btn-primary">

Manage KRs

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<div class="mt-4">

<a href="dashboard.php" class="btn btn-outline-primary">

← Back to Dashboard

</a>

</div>

</div>

<script>

const deptSelect = document.getElementById('deptSelect');
const ownerSelect = document.getElementById('ownerSelect');

deptSelect.addEventListener('change', function(){

const deptId = this.value;

for(let i=0;i<ownerSelect.options.length;i++){

const opt = ownerSelect.options[i];

if(opt.value==="") continue;

opt.style.display = opt.getAttribute('data-dept') === deptId ? 'block' : 'none';

}

ownerSelect.value="";

});

</script>

</body>

</html>