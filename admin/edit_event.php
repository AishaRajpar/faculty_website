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

$result = mysqli_query($conn, "SELECT * FROM events WHERE event_id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Event not found");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $event_date  = mysqli_real_escape_string($conn, $_POST['event_date']);
    $event_time  = $_POST['event_time'] ? "'" . mysqli_real_escape_string($conn, $_POST['event_time']) . "'" : "NULL";
    $location    = mysqli_real_escape_string($conn, trim($_POST['location']));

    if ($title === '' || $event_date === '') {
        $error = "Title and date are required.";
    } else {

        $filename = $row['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $filename = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/" . $filename);
        }

        $sql = "UPDATE events SET
                    title = '$title',
                    description = '$description',
                    event_date = '$event_date',
                    event_time = $event_time,
                    location = '$location',
                    image = '$filename'
                WHERE event_id = $id";

        if (mysqli_query($conn, $sql)) {
            header("Location: events.php");
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{ margin:0; padding:0; font-family:Arial, sans-serif; background:#f4f7f6; }
        .box{ width:92%; max-width:500px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.15); }
        .box h2{ text-align:center; color:#0F6E56; margin-bottom:25px; }
        input, textarea{
            width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc;
            border-radius:8px; outline:none; font-size:14px; box-sizing:border-box; font-family:inherit;
        }
        input:focus, textarea:focus{ border-color:#0F6E56; }
        label{ display:block; margin-bottom:8px; color:#333; font-weight:bold; }
        input[type="file"]{ padding:8px; background:#f9f9f9; }
        button{
            width:100%; padding:12px; background:#0F6E56; color:white; border:none;
            border-radius:8px; font-size:15px; cursor:pointer;
        }
        button:hover{ background:#0c5a45; }
        .error{ background:#fdecea; color:#c0392b; padding:10px; border-radius:6px; margin-bottom:15px; font-size:14px; }
        .back{ display:block; text-align:center; margin-top:15px; color:#0F6E56; text-decoration:none; }
        .current-img{ display:block; margin:0 auto 15px; max-width:150px; border-radius:8px; }
    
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

    <h2>Edit Event</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($row['image'])): ?>
        <img class="current-img" src="../assets/uploads/<?= htmlspecialchars($row['image']) ?>" alt="Current image">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Event Title" value="<?= htmlspecialchars($row['title']) ?>" required>

        <textarea name="description" rows="4" placeholder="Event description..."><?= htmlspecialchars($row['description']) ?></textarea>

        <label>Date</label>
        <input type="date" name="event_date" value="<?= htmlspecialchars($row['event_date']) ?>" required>

        <label>Time (optional)</label>
        <input type="time" name="event_time" value="<?= htmlspecialchars($row['event_time'] ?? '') ?>">

        <input type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($row['location'] ?? '') ?>">

        <label>Replace Event Image (optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Update Event</button>

    </form>

    <a class="back" href="events.php">&larr; Back to Events List</a>

</div>

</body>
</html>
