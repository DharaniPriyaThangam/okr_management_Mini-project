<?php 
include "admin_auth.php"; 
include "../config/db.php"; 

$message="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];
    $department = $_POST["department_id"];

    $stmt = $db->prepare("INSERT INTO users (name,email,password,role,department_id) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$email,$password,$role,$department]);

    $message="User added successfully!";
}

$users = $db->query("
    SELECT users.*, departments.name AS dept
    FROM users
    LEFT JOIN departments 
    ON users.department_id = departments.id
")->fetchAll(PDO::FETCH_ASSOC);

$departments = $db->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);

$totalUsers = count($users);
$totalDepartments = count($departments);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management</title>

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
    display:flex;
    justify-content:space-between;
    align-items:center;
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
    grid-template-columns:repeat(5,1fr);
    gap:10px;
}

input,select{
    padding:9px;
    border-radius:6px;
    border:1px solid #ccd6e0;
}

input:focus,select:focus{
    border-color:#1e5fa8;
    outline:none;
}

/* buttons */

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

/* search */

.search-box{
    margin-bottom:15px;
}

.search-box input{
    width:100%;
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
<h2>User Management</h2>
</div>

<?php if($message): ?>
<div class="success"><?= $message ?></div>
<?php endif; ?>

<!-- STATS -->
<div class="stats">

<div class="stat-box">
<h3><?= $totalUsers ?></h3>
<p>Total Users</p>
</div>

<div class="stat-box">
<h3><?= $totalDepartments ?></h3>
<p>Total Departments</p>
</div>

</div>

<br>

<!-- ADD USER -->

<div class="card">

<form method="post" class="form-grid">

<input name="name" placeholder="Name" required>

<input name="email" type="email" placeholder="Email" required>

<input name="password" type="password" placeholder="Password" required>

<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>

<select name="department_id">
<?php foreach ($departments as $d): ?>
<option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
<?php endforeach; ?>
</select>

<button>Add User</button>

</form>

</div>

<!-- USER LIST -->

<div class="card">

<div class="search-box">
<input type="text" id="search" placeholder="Search users..." onkeyup="filterUsers()">
</div>

<table id="userTable">

<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Department</th>
</tr>

<?php foreach ($users as $u): ?>

<tr>

<td><?= htmlspecialchars($u["name"]) ?></td>
<td><?= htmlspecialchars($u["email"]) ?></td>
<td><?= $u["role"] ?></td>
<td><?= $u["dept"] ?></td>

</tr>

<?php endforeach; ?>

</table>

</div>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</div>

<script>

function filterUsers(){

let input=document.getElementById("search").value.toLowerCase();
let rows=document.querySelectorAll("#userTable tr");

for(let i=1;i<rows.length;i++){

let text=rows[i].innerText.toLowerCase();

rows[i].style.display=text.includes(input) ? "" : "none";

}

}

</script>

</body>
</html>