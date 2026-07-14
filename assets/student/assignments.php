<?php
include("../../db.php");
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['name']) || !in_array($_SESSION['role'] ?? '', ['Admin','Student'])) {
    header("Location: ../../login.php");
    exit();
}

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT program_id FROM students WHERE user_id=" . intval($_SESSION['user_id'])));
$program_id = $student['program_id'] ?? 0;

$res = mysqli_query($conn, "SELECT * FROM assignments WHERE program_id = $program_id OR program_id IS NULL ORDER BY created_at DESC");
?>
<?php include("../../header.php"); ?>

<div class="container my-5">
    <h1 class="mb-4">My Assignments</h1>

    <?php if (mysqli_num_rows($res) === 0): ?>
        <p class="text-muted">No assignments posted yet.</p>
    <?php else: while($row = mysqli_fetch_assoc($res)): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                <p class="text-muted small">
                    Due: <?= $row['due_date'] ? date('d M Y', strtotime($row['due_date'])) : 'No due date' ?>
                </p>
                <?php if ($row['file']): ?>
                    <a href="../uploads/<?= htmlspecialchars($row['file']) ?>" target="_blank" class="btn btn-sm" style="background:#0F6E56;color:white;">Download File</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; endif; ?>
</div>

<?php include("../../footer.php"); ?>
