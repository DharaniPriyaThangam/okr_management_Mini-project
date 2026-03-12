<?php
try {
    $db = new PDO("sqlite:" . __DIR__ . "/../database/okr.sqlite");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Database connection failed");
}
?>
