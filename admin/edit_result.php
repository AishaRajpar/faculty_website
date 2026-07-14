<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin','Teacher'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) { die("Invalid ID"); }
$id = intval($_GET['id']);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM results WHERE result_id=$id"));
if (!$row) { die("Not found"); }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id     = intval($_POST['student_id']);
    $subject_name   = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    $exam_type      = mysqli_real_escape_string($conn, trim($_POST['exam_type']));
    $marks_obtained = floatval($_POST['marks_obtained']);
    $total_marks    = floatval($_POST['total_marks']);

    $sql = "UPDATE results SET student_id=$student_id, subject_name='$subject_name', exam_type='$exam_type',
            marks_obtained=$marks_obtained, total_marks=$total_marks WHERE result_id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: results.php");
        exit();
    } else {
        $error = "Failed: " . mysqli_error($conn);
    }
}

$students = mysqli_query($conn, "SELECT s.std_id, COALESCE(u.name, CONCAT('Student #', s.std_id)) AS name FROM students s LEFT JOIN users u ON s.user_id = u.user_id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Result</title>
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
.row2{ display:flex; gap:10px; }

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
    <h2>Edit Result</h2>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <select name="student_id" required>
            <?php mysqli_data_seek($students, 0); while($s = mysqli_fetch_assoc($students)): ?>
                <option value="<?= $s['std_id'] ?>" <?= $s['std_id']==$row['student_id']?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="subject_name" value="<?= htmlspecialchars($row['subject_name']) ?>" required>
        <input type="text" name="exam_type" value="<?= htmlspecialchars($row['exam_type'] ?? '') ?>">

        <div class="row2">
            <input type="number" step="0.01" name="marks_obtained" value="<?= $row['marks_obtained'] ?>" required>
            <input type="number" step="0.01" name="total_marks" value="<?= $row['total_marks'] ?>" required>
        </div>

        <button type="submit">Update Result</button>
    </form>
    <a class="back" href="results.php">&larr; Back to Results</a>
</div>
</body>
</html>
