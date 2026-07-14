<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin', 'Teacher'])) {
    header("Location: ../login.php");
    exit();
}

// A Teacher can only view their own panel, not someone else's
if (($_SESSION['role'] ?? '') === 'Teacher') {
    $teacher_id = $_SESSION['teacher_id'] ?? 0;
} else {
    $teacher_id = $_GET['teacher_id'] ?? 0;
}

$upload_error = "";
$upload_success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    if ($_FILES['profile_pic']['error'] == 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['profile_pic']['type'], $allowed)) {
            $filename = time() . "_" . basename($_FILES['profile_pic']['name']);
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../assets/uploads/" . $filename);

            mysqli_query($conn, "UPDATE teachers SET url = '$filename' WHERE teacher_id = " . intval($teacher_id));
            $upload_success = "Profile picture updated!";
        } else {
            $upload_error = "Please upload a JPG, PNG, or WEBP image.";
        }
    }
}

$teacherRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id = " . intval($teacher_id)));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teacher Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .topbar{
            background:#0F6E56;
            padding:10px;
        }

        .topbar a{
            color:white;
            text-decoration:none;
            padding:10px 12px;
            display:inline-block;
            border-radius:6px;
        }

        .topbar a:hover{
            background:#EF9F27;
            color:black;
        }

        .box{
            background:white;
            padding:20px;
            margin:20px;
            border-radius:10px;
        }
    
        @media (max-width: 768px) {
            .container, .box { width: 94% !important; max-width: 94% !important; margin-left: auto !important; margin-right: auto !important; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .top-bar { flex-direction: column; align-items: stretch !important; gap: 10px; }
            .top-bar form { flex-direction: column; }
        }
    </style>
</head>

<body>

<!-- MENU -->
<div class="topbar">

    <a href="teacher_panel.php?teacher_id=<?= $teacher_id ?>">Home</a>

    <a href="add_skills.php?teacher_id=<?= $teacher_id ?>">Skills</a>

    <a href="add_education.php?teacher_id=<?= $teacher_id ?>">Education</a>

    <a href="add_projects.php?teacher_id=<?= $teacher_id ?>">Projects</a>

    <a href="add_awards.php?teacher_id=<?= $teacher_id ?>">Awards</a>

    <a href="add_publication.php?teacher_id=<?= $teacher_id ?>">Publications</a>

    <a href="add_contacts.php?teacher_id=<?= $teacher_id ?>">Contacts</a>
    <a href="attendance.php">Mark Attendance</a>
    <a href="assignments.php">Assignments</a>
    <a href="results.php">Results</a>
    <a href="timetable.php">Timetable</a>

</div>

<!-- CONTENT -->
<div class="box">

    <h2>Teacher Portfolio Panel</h2>

    <?php if (!empty($teacherRow['url'])): ?>
        <img src="../assets/uploads/<?= htmlspecialchars($teacherRow['url']) ?>" alt="Profile" style="width:120px; height:120px; object-fit:cover; border-radius:50%; display:block; margin-bottom:15px;">
    <?php endif; ?>

    <?php if ($upload_error): ?>
        <p style="color:red;"><?= htmlspecialchars($upload_error) ?></p>
    <?php endif; ?>
    <?php if ($upload_success): ?>
        <p style="color:green;"><?= htmlspecialchars($upload_success) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="mb-3">
        <label class="form-label">Update Profile Picture</label><br>
        <input type="file" name="profile_pic" accept="image/*" required>
        <button type="submit" class="btn btn-sm" style="background:#0F6E56; color:white;">Upload</button>
    </form>

    <p>Select any section from above menu</p>

</div>

</body>
</html>