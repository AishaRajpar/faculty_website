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

$sql = "SELECT * FROM students WHERE std_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Student not found");
}

$programs = mysqli_query($conn, "SELECT * FROM program");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $program_id = $_POST['program_id'];
    $batch = $_POST['batch'];
    $roll = $_POST['rollno'];

    mysqli_query($conn, "UPDATE students 
        SET program_id='$program_id',
            std_batch='$batch',
            std_rollno='$roll'
        WHERE std_id=$id");

    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{
            font-family: 'Inter', Arial, sans-serif;
            background:#f4f6f9;
        }

        .box{ width:92%; max-width:450px; margin:40px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#0A4F3F; font-family:'Fraunces', serif;
        }

        select,input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:7px;
        }

        button{
            width:100%;
            padding:10px;
            background:#2980b9;
            color:white;
            border:none;
            border-radius:7px;
            font-size:16px;
        }

        button:hover{
            background:#1f6691;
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

    <h2> Edit Student</h2>

    <form method="POST">

        <select name="program_id">
            <?php while($p = mysqli_fetch_assoc($programs)) { ?>
                <option value="<?= $p['program_id'] ?>"
                    <?= $p['program_id'] == $row['program_id'] ? 'selected' : '' ?>>
                    <?= $p['program_name'] ?>
                </option>
            <?php } ?>
        </select>

        <input type="text" name="batch" value="<?= $row['std_batch'] ?>" required>
        <input type="text" name="rollno" value="<?= $row['std_rollno'] ?>" required>

        <button type="submit">Update Student</button>

    </form>

</div>

</body>
</html>