<?php
include "user_auth.php";
include "../config/db.php";

$kr_id = $_POST["kr_id"];
$current = $_POST["current_value"];

// Update only current value
$stmt = $db->prepare("
UPDATE key_results
SET current_value = ?
WHERE id = ?
");
$stmt->execute([$current,$kr_id]);

header("Location: dashboard.php");
exit;
