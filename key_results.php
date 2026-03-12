<?php
include "admin_auth.php";
include "../config/db.php";

if (!isset($_GET["objective_id"])) die("Objective not selected");

$objective_id = $_GET["objective_id"];

// Fetch objective title
$obj = $db->prepare("SELECT title FROM objectives WHERE id=?");
$obj->execute([$objective_id]);
$obj = $obj->fetch(PDO::FETCH_ASSOC);

// Count existing KRs
$countKR = $db->prepare("SELECT COUNT(*) as c FROM key_results WHERE objective_id=?");
$countKR->execute([$objective_id]);
$countKR = $countKR->fetch(PDO::FETCH_ASSOC);

// Add Key Result
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_kr'])) {

    if ($countKR['c'] >= 4) {
        $error = "Maximum 4 Key Results allowed for this objective.";
    } 
    else {

        $title = $_POST["title"];
        $target = $_POST["target_value"];

        $stmt = $db->prepare("
        INSERT INTO key_results 
        (objective_id,title,target_value,current_value)
        VALUES (?,?,?,0)
        ");

        $stmt->execute([$objective_id,$title,$target]);

        header("Location: key_results.php?objective_id=$objective_id");
        exit;
    }
}

// Fetch key results
$keyResults = $db->prepare("SELECT * FROM key_results WHERE objective_id=?");
$keyResults->execute([$objective_id]);
$keyResults = $keyResults->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

<title>Key Results</title>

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

.progress{
height:20px;
}

.btn-primary{
background:#0d6efd;
border:none;
}

.btn-primary:hover{
background:#0b5ed7;
}

.table thead{
background:#0d6efd;
color:white;
}

</style>

</head>

<body>

<div class="header">
Featech OKR Management • Key Results
</div>

<div class="container container-box">

<!-- Objective Title -->

<div class="card mb-4">

<div class="card-body">

<h4>
Objective:
<span class="text-primary">
<?= htmlspecialchars($obj['title']) ?>
</span>
</h4>

</div>
</div>


<!-- Error Message -->

<?php if(isset($error)): ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php endif; ?>


<!-- Add Key Result -->

<?php if($countKR['c'] < 4): ?>

<div class="card mb-4">

<div class="card-header bg-primary text-white">
Add Key Result
</div>

<div class="card-body">

<form method="post">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Key Result Title</label>

<input type="text" name="title" class="form-control" required>

</div>

<div class="col-md-3 mb-3">

<label class="form-label">Target Value</label>

<input type="number" name="target_value" class="form-control" required>

</div>

<div class="col-md-3 d-flex align-items-end">

<button name="add_kr" class="btn btn-primary w-100">
Add Key Result
</button>

</div>

</div>

</form>

</div>
</div>

<?php else: ?>

<div class="alert alert-info">
Maximum 4 Key Results reached for this objective.
</div>

<?php endif; ?>


<!-- Key Results Table -->

<div class="card">

<div class="card-header bg-primary text-white">
Key Results Progress
</div>

<div class="card-body">

<table class="table table-hover">

<thead>

<tr>

<th>Title</th>
<th>Target</th>
<th>Current</th>
<th>Progress</th>

</tr>

</thead>

<tbody>

<?php foreach ($keyResults as $kr): 

$progress = $kr['target_value']>0 ? ($kr["current_value"] / $kr["target_value"]) * 100 : 0;
$progress = round($progress);

?>

<tr>

<td><?= htmlspecialchars($kr["title"]) ?></td>

<td><?= $kr["target_value"] ?></td>

<td><?= $kr["current_value"] ?></td>

<td>

<div class="progress">

<div class="progress-bar bg-success"

style="width: <?= $progress ?>%">

<?= $progress ?>%

</div>

</div>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>


<!-- Back Button -->

<div class="mt-4">

<a href="objectives.php" class="btn btn-outline-primary">

← Back to Objectives

</a>

</div>

</div>

</body>

</html>