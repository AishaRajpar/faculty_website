<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin','Teacher'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) { die("Invalid ID"); }
$id = intval($_GET['id']);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM timetable WHERE timetable_id=$id"));
if (!$row) { die("Not found"); }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $program_id   = intval($_POST['program_id']);
    $teacher_id   = intval($_POST['teacher_id']);
    $subject_name = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    $day          = mysqli_real_escape_string($conn, $_POST['day_of_week']);
    $start        = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end          = mysqli_real_escape_string($conn, $_POST['end_time']);
    $room         = mysqli_real_escape_string($conn, trim($_POST['room']));

    $sql = "UPDATE timetable SET program_id=$program_id, teacher_id=$teacher_id, subject_name='$subject_name',
            day_of_week='$day', start_time='$start', end_time='$end', room='$room' WHERE timetable_id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: timetable.php");
        exit();
    } else {
        $error = "Failed: " . mysqli_error($conn);
    }
}

$programs = mysqli_query($conn, "SELECT * FROM program");
$teachers = mysqli_query($conn, "SELECT * FROM teachers");
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Timetable Slot</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{ margin:0; padding:0; font-family:Arial, sans-serif; background:#f4f7f6; }
.box{ width:92%; max-width:480px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.15); }
.box h2{ text-align:center; color:#0F6E56; margin-bottom:25px; }
input, select{ width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size:14px; }
button{ width:100%; padding:12px; background:#0F6E56; color:white; border:none; border-radius:8px; font-size:15px; cursor:pointer; }
.error{ background:#fdecea; color:#c0392b; padding:10px; border-radius:6px; margin-bottom:15px; font-size:14px; }
.back{ display:block; text-align:center; margin-top:15px; color:#0F6E56; text-decoration:none; }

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
    <h2>Edit Timetable Slot</h2>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <select name="program_id" required>
            <?php while($p = mysqli_fetch_assoc($programs)): ?>
                <option value="<?= $p['program_id'] ?>" <?= $p['program_id']==$row['program_id']?'selected':'' ?>><?= htmlspecialchars($p['program_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <select name="teacher_id">
            <option value="">Select Teacher (optional)</option>
            <?php while($t = mysqli_fetch_assoc($teachers)): ?>
                <option value="<?= $t['teacher_id'] ?>" <?= $t['teacher_id']==$row['teacher_id']?'selected':'' ?>><?= htmlspecialchars($t['teacher_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="subject_name" value="<?= htmlspecialchars($row['subject_name']) ?>" required>

        <select name="day_of_week" required>
            <?php foreach($days as $d): ?>
                <option value="<?= $d ?>" <?= $d==$row['day_of_week']?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
        </select>

        <label>Start Time</label>
        <input type="time" name="start_time" value="<?= $row['start_time'] ?>" required>
        <label>End Time</label>
        <input type="time" name="end_time" value="<?= $row['end_time'] ?>" required>

        <input type="text" name="room" value="<?= htmlspecialchars($row['room'] ?? '') ?>" placeholder="Room">

        <button type="submit">Update Slot</button>
    </form>
    <a class="back" href="timetable.php">&larr; Back to Timetable</a>
</div>
</body>
</html>
