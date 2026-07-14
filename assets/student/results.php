<?php
include("../../db.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['name']) || !in_array($_SESSION['role'] ?? '', ['Admin','Student'])) {
    header("Location: ../../login.php");
    exit();
}

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT std_id FROM students WHERE user_id=" . intval($_SESSION['user_id'])));
$std_id = $student['std_id'] ?? 0;

$res = mysqli_query($conn, "SELECT * FROM results WHERE student_id=$std_id ORDER BY created_at DESC");
?>
<?php include("../../header.php"); ?>

<div class="container my-5">
    <h1 class="mb-4">My Results</h1>

    <div class="table-responsive"><table class="table table-bordered bg-white">
        <tr><th>Subject</th><th>Exam Type</th><th>Marks</th><th>Percentage</th></tr>
        <?php if (mysqli_num_rows($res) === 0): ?>
            <tr><td colspan="4" class="text-center text-muted">No results published yet.</td></tr>
        <?php else: while($row = mysqli_fetch_assoc($res)):
            $pct = $row['total_marks'] > 0 ? round(($row['marks_obtained'] / $row['total_marks']) * 100, 1) : 0;
        ?>
            <tr>
                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                <td><?= htmlspecialchars($row['exam_type'] ?: '—') ?></td>
                <td><?= $row['marks_obtained'] ?> / <?= $row['total_marks'] ?></td>
                <td><?= $pct ?>%</td>
            </tr>
        <?php endwhile; endif; ?>
    </table></div>
</div>

<?php include("../../footer.php"); ?>
