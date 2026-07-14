<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin','Teacher'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) { die("Invalid ID"); }
$id = intval($_GET['id']);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM assignments WHERE assignment_id=$id"));
if (!$row) { die("Not found"); }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $due_date    = $_POST['due_date'] ? "'" . mysqli_real_escape_string($conn, $_POST['due_date']) . "'" : "NULL";
    $program_id  = $_POST['program_id'] ? intval($_POST['program_id']) : "NULL";

    $filename = $row['file'];
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $filename = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../assets/uploads/" . $filename);
    }

    $sql = "UPDATE assignments SET title='$title', description='$description', due_date=$due_date,
            program_id=$program_id, file='$filename' WHERE assignment_id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: assignments.php");
        exit();
    } else {
        $error = "Failed: " . mysqli_error($conn);
    }
}

$programs = mysqli_query($conn, "SELECT * FROM program");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Assignment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{ margin:0; padding:0; font-family:Arial, sans-serif; background:#f4f7f6; }
.box{ width:92%; max-width:500px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.15); }
.box h2{ text-align:center; color:#0F6E56; margin-bottom:25px; }
input, select, textarea{ width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size:14px; font-family:inherit; }
button{ width:100%; padding:12px; background:#0F6E56; color:white; border:none; border-radius:8px; font-size:15px; cursor:pointer; }
.error{ background:#fdecea; color:#c0392b; padding:10px; border-radius:6px; margin-bottom:15px; font-size:14px; }
.back{ display:block; text-align:center; margin-top:15px; color:#0F6E56; text-decoration:none; }
label{ display:block; margin-bottom:8px; font-weight:bold; }

        @media (max-width: 768px) {
            .container, .box { width: 94% !important; max-width: 94% !important; margin-left: auto !important; margin-right: auto !important; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .top-bar { flex-direction: column; align-items: stretch !important; gap: 10px; }
            .top-bar form { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Edit Assignment</h2>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
        <textarea name="description" rows="4"><?= htmlspecialchars($row['description']) ?></textarea>

        <select name="program_id">
            <option value="">All Programs</option>
            <?php while($p = mysqli_fetch_assoc($programs)): ?>
                <option value="<?= $p['program_id'] ?>" <?= $p['program_id']==$row['program_id']?'selected':'' ?>><?= htmlspecialchars($p['program_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Due Date</label>
        <input type="date" name="due_date" value="<?= $row['due_date'] ?>">

        <label>Replace File (optional)</label>
        <input type="file" name="file">

        <button type="submit">Update Assignment</button>
    </form>
    <a class="back" href="assignments.php">&larr; Back to Assignments</a>
</div>
</body>
</html>
