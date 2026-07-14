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

$result = mysqli_query($conn, "SELECT * FROM program WHERE program_id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Program not found");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $program_name = mysqli_real_escape_string($conn, trim($_POST['program_name']));
    $dept_id      = intval($_POST['dept_id']);

    if ($program_name === '') {
        $error = "Program name is required.";
    } else {
        $sql = "UPDATE program SET program_name = '$program_name', dept_id = $dept_id WHERE program_id = $id";

        if (mysqli_query($conn, $sql)) {
            header("Location: programs.php");
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}

$depts = mysqli_query($conn, "SELECT * FROM departments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Program</title>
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

        .box{ width:92%; max-width:450px; margin:40px auto;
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

        input, select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            font-size:14px;
            box-sizing:border-box;
        }

        input:focus, select:focus{
            border-color:#0F6E56;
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
        }

        button:hover{
            background:#0c5a45;
        }

        .error{
            background:#fdecea;
            color:#c0392b;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            font-size:14px;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#0F6E56;
            text-decoration:none;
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

    <h2>Edit Program</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="program_name" placeholder="Program Name" value="<?= htmlspecialchars($row['program_name']) ?>" required>

        <select name="dept_id" required>
            <option value="">Select Department</option>
            <?php while($d = mysqli_fetch_assoc($depts)): ?>
                <option value="<?= $d['dept_id'] ?>" <?= $d['dept_id']==$row['dept_id']?'selected':'' ?>>
                    <?= htmlspecialchars($d['dept_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Update Program</button>

    </form>

    <a class="back" href="programs.php">&larr; Back to Programs List</a>

</div>

</body>
</html>
