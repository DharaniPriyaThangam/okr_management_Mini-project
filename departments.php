<?php
include "admin_auth.php";
include "../config/db.php";

$message = "";

/* ADD */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name = trim($_POST["name"]);

    if (!empty($name)) {
        $stmt = $db->prepare("INSERT INTO departments (name) VALUES (?)");
        $stmt->execute([$name]);
        $message = "Department added successfully!";
    }
}

/* DELETE */
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $db->prepare("DELETE FROM departments WHERE id=?")->execute([$id]);
    header("Location: departments.php");
    exit();
}

/* UPDATE */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = trim($_POST["name"]);

    $db->prepare("UPDATE departments SET name=? WHERE id=?")
       ->execute([$name, $id]);

    $message = "Department updated successfully!";
}

/* FETCH */
$departments = $db->query("
    SELECT d.*, 
           (SELECT COUNT(*) FROM users u WHERE u.department_id = d.id) as user_count
    FROM departments d
    ORDER BY d.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$totalDepartments = count($departments);
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")
                 ->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Department Management</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f1f5fb;
    padding: 30px;
}

.container { max-width: 1100px; margin: auto; }

.header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.header h2 {
    color:#0d3b66;
    font-weight:600;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(13,59,102,0.08);
    margin-bottom: 25px;
    transition: 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 22px rgba(13,59,102,0.15);
}

/* ===== STATS CARDS ===== */
.stats {
    display: flex;
    gap: 20px;
}

.stat-box {
    flex: 1;
    background: linear-gradient(135deg,#0d3b66,#1e5fa8);
    color: white;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
}

.stat-box h3 {
    font-size:28px;
    margin-bottom:5px;
}

.stat-box p {
    opacity:0.9;
}

/* ===== FORM ===== */
form input[type="text"] {
    padding: 9px;
    border-radius: 6px;
    border: 1px solid #ccd6e0;
    outline:none;
}

form input[type="text"]:focus {
    border-color:#1e5fa8;
    box-shadow:0 0 4px rgba(30,95,168,0.3);
}

button {
    padding: 7px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight:500;
    transition:0.2s;
}

.add-btn {
    background:#1e5fa8;
    color:white;
}
.add-btn:hover {
    background:#164a84;
}

.edit-btn {
    background:#2c7be5;
    color:white;
}
.edit-btn:hover {
    background:#1a5fc4;
}

.delete-btn {
    background:#dc3545;
    color:white;
}
.delete-btn:hover {
    background:#b02a37;
}

/* ===== TABLE ===== */
table {
    width:100%;
    border-collapse: collapse;
    font-size:14px;
}

th {
    background:#0d3b66;
    color:white;
    padding:12px;
    text-align:left;
}

td {
    padding:10px;
    border-bottom:1px solid #e0e6ed;
}

tr:hover {
    background:#f0f6ff;
}

/* ===== ALERT ===== */
.success {
    background:#e6f0ff;
    color:#0d3b66;
    padding:12px;
    border-left:4px solid #1e5fa8;
    border-radius:6px;
    margin-bottom:15px;
}

/* ===== SEARCH ===== */
.search-box input {
    width:100%;
    padding:9px;
    border-radius:6px;
    border:1px solid #ccd6e0;
}

.search-box input:focus {
    border-color:#1e5fa8;
}
</style>
</head>
<body>

<div class="container">

<div class="header">
    <h2> Department Management</h2>
</div>

<?php if($message): ?>
<div class="success"><?= $message ?></div>
<?php endif; ?>

<!-- 🔥 STATS -->
<div class="stats">
    <div class="stat-box">
        <h3><?= $totalDepartments ?></h3>
        <p>Total Departments</p>
    </div>
    <div class="stat-box">
        <h3><?= $totalUsers ?></h3>
        <p>Total Users</p>
    </div>
</div>

<br>

<!-- 🔥 ADD -->
<div class="card">
<form method="post">
    <input type="text" name="name" placeholder="Enter Department Name" required>
    <button class="add-btn" name="add">Add Department</button>
</form>
</div>

<!-- 🔥 SEARCH -->
<div class="card">
<div class="search-box">
    <input type="text" id="search" placeholder="Search Department..." onkeyup="filterTable()">
</div>

<table id="deptTable">
<tr>
<th>ID</th>
<th>Name</th>
<th>Total Users</th>
<th>Action</th>
</tr>

<?php foreach ($departments as $d): ?>
<tr>
<td><?= $d["id"] ?></td>
<td>
<form method="post" style="display:flex; gap:5px;">
<input type="hidden" name="id" value="<?= $d["id"] ?>">
<input type="text" name="name" value="<?= htmlspecialchars($d["name"]) ?>">
<button class="edit-btn" name="update">Update</button>
</form>
</td>
<td><?= $d["user_count"] ?></td>
<td>
<a href="?delete=<?= $d["id"] ?>" onclick="return confirm('Delete this department?')">
<button class="delete-btn">Delete</button>
</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

<script>
function filterTable() {
    let input = document.getElementById("search");
    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("#deptTable tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].innerText.toLowerCase();
        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
}
</script>

</body>
</html>