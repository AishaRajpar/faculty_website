<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin','Teacher'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) { die("Invalid ID"); }
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM results WHERE result_id=$id");
header("Location: results.php");
exit();
?>
