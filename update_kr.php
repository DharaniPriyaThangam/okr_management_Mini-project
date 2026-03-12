<?php
include "user_auth.php";
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kr_id = $_POST['kr_id'];
    $current = $_POST['current_value'];

    // 1️⃣ Update KR current value
    $stmt = $db->prepare("UPDATE key_results SET current_value=? WHERE id=?");
    $stmt->execute([$current, $kr_id]);

    // 2️⃣ Find objective ID for this KR
    $stmt = $db->prepare("SELECT objective_id FROM key_results WHERE id=?");
    $stmt->execute([$kr_id]);
    $objective = $stmt->fetch(PDO::FETCH_ASSOC);

    $objective_id = $objective['objective_id'];

    // 3️⃣ Fetch all KRs of this objective
    $stmt = $db->prepare("SELECT * FROM key_results WHERE objective_id=?");
    $stmt->execute([$objective_id]);
    $krs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4️⃣ Check if all KRs are completed
    $completed = true;
    foreach ($krs as $kr) {
        if ($kr['current_value'] < $kr['target_value']) {
            $completed = false;
            break;
        }
    }

    // 5️⃣ Update objective status
    $status = $completed ? "Completed" : "In Progress";
    $stmt = $db->prepare("UPDATE objectives SET status=? WHERE id=?");
    $stmt->execute([$status, $objective_id]);
}

// 6️⃣ Go back to dashboard
header("Location: dashboard.php");
exit;
