<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$res = mysqli_query($conn, "SELECT p.*, d.dept_name FROM program p LEFT JOIN departments d ON p.dept_id = d.dept_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Programs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{
            font-family: 'Inter', Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
        }

        .container{
            padding:20px;
        }

        h1{
            color:#0A4F3F; font-family:'Fraunces', serif;
            margin-bottom:20px;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        }

        .btn{
            background:#27ae60;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:7px;
        }

        .btn:hover{
            background:#219150;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            border-radius:10px;
            overflow:hidden;
        }

        th{
            background:#0F6E56;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f1f1f1;
        }

        .edit{
            background:#2980b9;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:6px;
        }

        .delete{
            background:#e74c3c;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:6px;
        }

        .logout{
            background:blue;
            color:white;
            text-decoration:none;
            padding:6px 10px;
            border-radius:6px;
        }

        .back{
            background:#7f8c8d;
            color:white;
            text-decoration:none;
            padding:6px 10px;
            border-radius:6px;
        }

        .no-data{
            padding:15px;
            text-align:center;
            color:#777;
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

    <div class="top-bar">
        <h1>Manage Programs</h1>
        <a class="btn" href="add_program.php">+ Add Program</a>
    </div>

    <table>
    <tr>
        <th>ID</th>
        <th>Program Name</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

    <?php if (mysqli_num_rows($res) === 0): ?>
        <tr><td colspan="4" class="no-data">No programs added yet.</td></tr>
    <?php else: ?>
        <?php while($row = mysqli_fetch_assoc($res)) { ?>
        <tr>
            <td><?= $row['program_id'] ?></td>
            <td><?= htmlspecialchars($row['program_name']) ?></td>
            <td><?= htmlspecialchars($row['dept_name'] ?? '—') ?></td>
            <td>
                <a class="edit" href="edit_program.php?id=<?= $row['program_id'] ?>">Edit</a>
                <a class="delete" href="delete_program.php?id=<?= $row['program_id'] ?>" onclick="return confirm('Delete this program?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    <?php endif; ?>

    </table>

    <br><br>
    <a class="back" href="dashboard.php">&larr; Dashboard</a>
    <a class="logout" href="../log.php">Logout</a>

</div>

</body>
</html>
