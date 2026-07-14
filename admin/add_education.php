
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
$teacher_id = $_GET['teacher_id'];

if($_SERVER['REQUEST_METHOD']=='POST'){

$degree = $_POST['degree'];
$inst   = $_POST['inst'];
$year   = $_POST['year'];

mysqli_query($conn,"INSERT INTO education
(teacher_id,degree_name,institute_name,passing_year)
VALUES
('$teacher_id','$degree','$inst','$year')");

header("Location: teacher_panel.php?teacher_id=$teacher_id");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Education</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


<style>
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: #f4f7f6;
}

/* Center container */
.container {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card box */
.form-box {
    width: 380px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

/* Title */
.form-box h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #0F6E56;
}

/* Inputs */
.form-box input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.form-box input:focus {
    border-color: #0F6E56;
}

/* Button */
.form-box button {
    width: 100%;
    padding: 12px;
    background:#0F6E56;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

.form-box button:hover {
    background: #0c5a45;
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

        <h2>Add Education</h2>

        <form method="POST">
            <input type="text" name="degree" placeholder="Degree Name" required>
            <input type="text" name="inst" placeholder="Institute Name" required>
            <input type="number" name="year" placeholder="Passing Year" required>
            <button type="submit">Add Education</button>
        </form>

    </div>

</div>

</body>
</html>