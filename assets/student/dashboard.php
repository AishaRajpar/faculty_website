<?php
include("../../db.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['name']) || !in_array($_SESSION['role'] ?? '', ['Admin', 'Student'])) {
    header("Location: ../../login.php");
    exit();
}

$upload_error = "";
$upload_success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    if ($_FILES['profile_pic']['error'] == 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['profile_pic']['type'], $allowed)) {
            $filename = time() . "_" . basename($_FILES['profile_pic']['name']);
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../uploads/" . $filename);

            mysqli_query($conn, "UPDATE students SET std_img = '$filename' WHERE user_id = " . intval($_SESSION['user_id']));
            $upload_success = "Profile picture updated!";
        } else {
            $upload_error = "Please upload a JPG, PNG, or WEBP image.";
        }
    } else {
        $upload_error = "Please choose a file to upload.";
    }
}

$query = "SELECT s.*, u.name, p.program_name
          FROM students s
          JOIN users u ON s.user_id = u.user_id
          JOIN program p ON s.program_id = p.program_id
          WHERE s.user_id = " . intval($_SESSION['user_id']);

$student_result = mysqli_query($conn, $query);
?>

<?php include("../../header.php"); ?>

<main>
    <div class="library-wrapper">
        <h1>
            Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
        </h1>

        <div>
            <span>Student Dashboard</span>
        </div>
    </div>

    <div style="display:flex; gap:10px; margin:15px 0; flex-wrap:wrap;">
        <a href="attendance.php" style="background:#0F6E56;color:white;padding:8px 14px;border-radius:6px;text-decoration:none;">My Attendance</a>
        <a href="results.php" style="background:#0F6E56;color:white;padding:8px 14px;border-radius:6px;text-decoration:none;">My Results</a>
        <a href="assignments.php" style="background:#0F6E56;color:white;padding:8px 14px;border-radius:6px;text-decoration:none;">My Assignments</a>
        <a href="/faculty_website/timetable.php" style="background:#0F6E56;color:white;padding:8px 14px;border-radius:6px;text-decoration:none;">Timetable</a>
    </div>

    <?php if ($upload_error): ?>
        <p style="color:red;"><?= htmlspecialchars($upload_error) ?></p>
    <?php endif; ?>
    <?php if ($upload_success): ?>
        <p style="color:green;"><?= htmlspecialchars($upload_success) ?></p>
    <?php endif; ?>

    <div>
        <?php while($row = mysqli_fetch_assoc($student_result)) { ?>
            <div>
                <img src="/faculty_website/assets/uploads/<?= htmlspecialchars($row['std_img'] ?? 'std1.jpeg') ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="width:150px; height:150px; object-fit:cover; border-radius:50%;">
            </div>

            <div>
                <!-- <h3><?= $row['name']; ?></h3> -->
                <p><?= $row['std_batch']; ?></p>
                <p><?= $row['std_rollno']; ?></p>
                <p><?= $row['program_name']; ?></p>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data" style="margin-top:15px;">
            <label>Update Profile Picture:</label><br>
            <input type="file" name="profile_pic" accept="image/*" required>
            <button type="submit">Upload</button>
        </form>
    </div>
</main>

<?php include("../../footer.php"); ?>