<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['Admin', 'Teacher'])) {
    header("Location: ../login.php");
    exit();
}

// A Teacher can only manage their own portfolio, not someone else's
if (($_SESSION['role'] ?? '') === 'Teacher') {
    $_GET['teacher_id'] = $_SESSION['teacher_id'] ?? 0;
}

if (!isset($_GET['teacher_id'])) {
    die("Teacher ID Missing");
}

$teacher_id = $_GET['teacher_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $portfolio_description = $_POST['portfolio_description'];

    $sql = "INSERT INTO portfolio
    (
        teacher_id,
        portfolio_description
    )
    VALUES
    (
        '$teacher_id',
        '$portfolio_description'
    )";

    if(mysqli_query($conn, $sql)){

        header("Location: teacher_panel.php?teacher_id=".$teacher_id);
        exit();
    }
    else{
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{
            font-family: 'Inter', Arial, sans-serif;
            background:#f4f6f9;
        }

        .box{ width:92%; max-width:600px; margin:40px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        textarea{
            width:100%;
            height:200px;
            padding:10px;
            resize:none;
        }

        button{
            width:100%;
            padding:10px;
            margin-top:10px;
            border:none;
            background:#27ae60;
            color:white;
            cursor:pointer;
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

    <h2>Add Portfolio Description</h2>

    <form method="POST">

        <textarea
            name="portfolio_description"
            placeholder="Write teacher portfolio description..."
            required></textarea>

        <button type="submit">
            Save Portfolio
        </button>

    </form>

</div>

</body>
</html>