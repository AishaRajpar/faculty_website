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

$result = mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Teacher not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $designation  = mysqli_real_escape_string($conn, $_POST['designation']);
    $dept_id      = intval($_POST['dept_id']);
    $linkedin_url = mysqli_real_escape_string($conn, $_POST['linkedin_url']);
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']);

    $filename = $row['url']; // keep old image unless a new one is uploaded

    if (isset($_FILES['url']) && $_FILES['url']['error'] == 0) {
        $filename = time() . "_" . $_FILES['url']['name'];
        move_uploaded_file($_FILES['url']['tmp_name'], "../assets/uploads/" . $filename);
    }

    $sql = "UPDATE teachers SET
                teacher_name = '$teacher_name',
                email = '$email',
                designation = '$designation',
                dept_id = $dept_id,
                linkedin_url = '$linkedin_url',
                gender = '$gender',
                url = '$filename'
            WHERE teacher_id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: teachers.php");
        exit();
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:#f4f7f6;
        }

        .box{ width:92%; max-width:500px; margin:40px auto;
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.15);
        }

        .box h2{
            text-align:center;
            color:#0F6E56;
            margin-bottom:25px;
        }

        input,
        select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            font-size:14px;
            box-sizing:border-box;
        }

        input:focus,
        select:focus{
            border-color:#0F6E56;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#333;
            font-weight:bold;
        }

        input[type="file"]{
            padding:8px;
            background:#f9f9f9;
        }

        button{
            width:100%;
            padding:12px;
            background:#0F6E56;
            color:white;
            border:none;
            border-radius:8px;
            font-size:15px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#0c5a45;
        }

        .current-img{
            display:block;
            margin:0 auto 15px;
            max-width:120px;
            border-radius:8px;
        }

        .error{
            background:#fdecea;
            color:#c0392b;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            font-size:14px;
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

<div class="box">

    <h2>Edit Teacher</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($row['url'])): ?>
        <img class="current-img" src="../assets/uploads/<?= htmlspecialchars($row['url']) ?>" alt="Current photo">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="text"
            name="teacher_name"
            placeholder="Teacher Name"
            value="<?= htmlspecialchars($row['teacher_name']) ?>"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            value="<?= htmlspecialchars($row['email']) ?>"
        >

        <input
            type="text"
            name="designation"
            placeholder="Designation"
            value="<?= htmlspecialchars($row['designation']) ?>"
        >

        <input
            type="text"
            name="linkedin_url"
            placeholder="LinkedIn URL"
            value="<?= htmlspecialchars($row['linkedin_url']) ?>"
        >

        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male" <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
            <option value="Female" <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>

        <select name="dept_id" required>
            <option value="">Select Department</option>

            <?php
            $dept = mysqli_query($conn, "SELECT dept_id, dept_name FROM departments");
            while($d = mysqli_fetch_assoc($dept)){
            ?>
                <option value="<?= $d['dept_id']; ?>" <?= $d['dept_id']==$row['dept_id']?'selected':'' ?>>
                    <?= htmlspecialchars($d['dept_name']); ?>
                </option>
            <?php } ?>

        </select>

        <label>Replace Teacher Image (optional)</label>

        <input
            type="file"
            name="url"
            accept="image/*"
        >

        <button type="submit">
            Update Teacher
        </button>

    </form>

</div>

</body>
</html>
