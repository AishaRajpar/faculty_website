<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title   = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $posted_by = mysqli_real_escape_string($conn, $_SESSION['name'] ?? 'Admin');

    if ($title === '' || $content === '') {
        $error = "Title and content are required.";
    } else {

        $filename = "";

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $filename = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/" . $filename);
        }

        $sql = "INSERT INTO news (title, content, image, posted_by)
                VALUES ('$title', '$content', '$filename', '$posted_by')";

        if (mysqli_query($conn, $sql)) {
            header("Location: news.php");
            exit();
        } else {
            $error = "Failed to post news: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add News</title>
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
        textarea{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            font-size:14px;
            box-sizing:border-box;
            font-family:inherit;
        }

        input:focus,
        textarea:focus{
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

    <h2>Add News / Announcement</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Title" required>

        <textarea name="content" rows="5" placeholder="Write the announcement..." required></textarea>

        <label>Image (optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Post News</button>

    </form>

    <a class="back" href="news.php">&larr; Back to News List</a>

</div>

</body>
</html>
