


<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];

    mysqli_query($conn, "INSERT INTO teachers(teacher_name) VALUES('$name')");

    header("Location: teachers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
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

        .container{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .form-box{
            width:350px;
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.15);
        }

        .form-box h2{
            text-align:center;
            margin-bottom:20px;
            color:#0F6E56;
        }

        .form-box input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            font-size:14px;
            box-sizing:border-box;
        }

        .form-box input:focus{
            border-color:#0F6E56;
        }

        .form-box button{
            width:100%;
            padding:12px;
            background:#0F6E56;
            color:white;
            border:none;
            border-radius:8px;
            font-size:15px;
            cursor:pointer;
        }

        .form-box button:hover{
            background:#0c5a45;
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

<div class="container">

    <div class="form-box">

        <h2>Add Teacher</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Teacher Name" required>
            <button type="submit">Save Teacher</button>
        </form>

    </div>

</div>

</body>
</html>