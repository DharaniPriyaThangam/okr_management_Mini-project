<?php
session_start();
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] == "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>OKR Login | Featech Business Solutions</title>

<style>
    /* Full page centering */
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #a2bbdd; /* Soft professional background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* The Login Card */
    .login-container {
        background: #5868c4;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    /* Logo Styling */
    .login-container img {
        width: 200px;
        height: 100px;
        margin-bottom: 20px;
    }

    .company {
        font-size: 24px;
        font-weight: bold;
        color: #ffffff;
        margin-bottom: 5px;
    }

    .subtitle {
        font-size: 14px;
        color: #fffefe;
        margin-bottom: 30px;
    }

    /* Form Fields */
    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #be3636;
        border-radius: 6px;
        box-sizing: border-box; /* Ensures padding doesn't break width */
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #0056b3;
    }

    .error {
        color: #d9534f;
        background: #f9d6d5;
        padding: 10px;
        border-radius: 4px;
        margin-top: 15px;
        font-size: 13px;
    }
</style>
</head>

<body>
    <div class="login-container">
        <!-- Logo at the top -->
        <img src="assets/lgo.png" alt="Featech Logo">


        <div class="company">Featech Business Solutions</div>
        <div class="subtitle">OKR Management System</div>

        <form method="post">
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>

            <?php if (isset($error)): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
