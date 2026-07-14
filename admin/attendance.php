<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin','Teacher'])) {
    header("Location: ../login.php");
    exit();
}

$success = "";
$program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : (isset($_POST['program_id']) ? intval($_POST['program_id']) : 0);
$att_date   = isset($_GET['att_date']) ? $_GET['att_date'] : (isset($_POST['att_date']) ? $_POST['att_date'] : date('Y-m-d'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_attendance'])) {
    $teacher_id = $_SESSION['teacher_id'] ?? null;
    $teacher_sql = $teacher_id ? intval($teacher_id) : "NULL";
    $safe_date = mysqli_real_escape_string($conn, $att_date);

    foreach ($_POST['status'] as $student_id => $status) {
        $student_id = intval($student_id);
        $status = mysqli_real_escape_string($conn, $status);
        mysqli_query($conn, "INSERT INTO attendance (student_id, teacher_id, program_id, attendance_date, status)
            VALUES ($student_id, $teacher_sql, $program_id, '$safe_date', '$status')
            ON DUPLICATE KEY UPDATE status='$status', teacher_id=$teacher_sql");
    }
    $success = "Attendance saved for " . htmlspecialchars($att_date);
}

$programs = mysqli_query($conn, "SELECT * FROM program");

$students = [];
if ($program_id) {
    $res = mysqli_query($conn, "SELECT s.std_id, COALESCE(u.name, CONCAT('Student #', s.std_id)) AS name
        FROM students s
        LEFT JOIN users u ON s.user_id = u.user_id
        WHERE s.program_id = $program_id");

    $existing = [];
    $safe_date = mysqli_real_escape_string($conn, $att_date);
    $er = mysqli_query($conn, "SELECT student_id, status FROM attendance WHERE program_id=$program_id AND attendance_date='$safe_date'");
    while ($e = mysqli_fetch_assoc($er)) { $existing[$e['student_id']] = $e['status']; }

    while ($row = mysqli_fetch_assoc($res)) {
        $row['status'] = $existing[$row['std_id']] ?? 'Present';
        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{ font-family: 'Inter', Arial, sans-serif; background:#f4f6f9; margin:0; }
.container{ padding:20px; max-width:800px; margin:0 auto; }
h1{ color:#0A4F3F; font-family:'Fraunces', serif; }
select, input[type=date]{ padding:10px; border-radius:6px; border:1px solid #ccc; margin-right:10px; }
table{ width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 10px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden; margin-top:15px; }
th{ background:#0F6E56; color:white; padding:10px; }
td{ padding:10px; text-align:center; border-bottom:1px solid #ddd; }
.btn{ background:#27ae60; color:white; padding:10px 15px; text-decoration:none; border:none; border-radius:7px; cursor:pointer; }
.success{ background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-top:15px; }
.back{ background:#7f8c8d; color:white; text-decoration:none; padding:6px 10px; border-radius:6px; }
.logout{ background:blue; color:white; text-decoration:none; padding:6px 10px; border-radius:6px; }

        @media (max-width: 768px) {
            .container, .box { width: 94% !important; max-width: 94% !important; margin-left: auto !important; margin-right: auto !important; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .top-bar { flex-direction: column; align-items: stretch !important; gap: 10px; }
            .top-bar form { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Mark Attendance</h1>

    <form method="GET">
        <select name="program_id" onchange="this.form.submit()">
            <option value="">Select Program</option>
            <?php mysqli_data_seek($programs, 0); while($p = mysqli_fetch_assoc($programs)): ?>
                <option value="<?= $p['program_id'] ?>" <?= $program_id==$p['program_id']?'selected':'' ?>><?= htmlspecialchars($p['program_name']) ?></option>
            <?php endwhile; ?>
        </select>
        <input type="date" name="att_date" value="<?= htmlspecialchars($att_date) ?>" onchange="this.form.submit()">
    </form>

    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>

    <?php if ($program_id && count($students) > 0): ?>
    <form method="POST">
        <input type="hidden" name="program_id" value="<?= $program_id ?>">
        <input type="hidden" name="att_date" value="<?= htmlspecialchars($att_date) ?>">
        <table>
            <tr><th>Student</th><th>Status</th></tr>
            <?php foreach($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td>
                    <select name="status[<?= $s['std_id'] ?>]">
                        <option value="Present" <?= $s['status']=='Present'?'selected':'' ?>>Present</option>
                        <option value="Absent" <?= $s['status']=='Absent'?'selected':'' ?>>Absent</option>
                        <option value="Leave" <?= $s['status']=='Leave'?'selected':'' ?>>Leave</option>
                    </select>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <button type="submit" name="submit_attendance" class="btn">Save Attendance</button>
    </form>
    <?php elseif ($program_id): ?>
        <p>No students found in this program.</p>
    <?php endif; ?>

    <br><br>
    <a class="back" href="dashboard.php">&larr; Dashboard</a>
    <a class="logout" href="../log.php">Logout</a>
</div>
</body>
</html>
