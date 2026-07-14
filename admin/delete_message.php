<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM messages WHERE message_id=$id");

header("Location: messages.php");
exit();
?>
