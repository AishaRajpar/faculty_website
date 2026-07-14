<?php
include("../../db.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['name']) || !in_array($_SESSION['role'] ?? '', ['Admin','Student'])) {
    header("Location: ../../login.php");
    exit();
}

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT std_id FROM students WHERE user_id=" . intval($_SESSION['user_id'])));
$std_id = $student['std_id'] ?? 0;

$res = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id=$std_id ORDER BY attendance_date DESC");

$total = mysqli_num_rows($res);
$present = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM attendance WHERE student_id=$std_id AND status='Present'"))['c'];
$percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
?>
<?php include("../../header.php"); ?>

<div class="container my-5">
    <h1 class="mb-3">My Attendance</h1>
    <p><strong>Overall: <?= $present ?> / <?= $total ?> days present (<?= $percentage ?>%)</strong></p>

    <div class="table-responsive"><table class="table table-bordered bg-white">
        <tr><th>Date</th><th>Status</th></tr>
        <?php if ($total === 0): ?>
            <tr><td colspan="2" class="text-center text-muted">No attendance records yet.</td></tr>
        <?php else: while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= date('d M Y', strtotime($row['attendance_date'])) ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
        <?php endwhile; endif; ?>
    </table></div>
</div>

<?php include("../../footer.php"); ?>
