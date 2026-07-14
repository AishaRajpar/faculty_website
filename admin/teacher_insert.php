
<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $dept_id = intval($_POST['dept_id']);
    $linkedin_url = mysqli_real_escape_string($conn, $_POST['linkedin_url']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    $filename = "";

    // Image Upload
    if(isset($_FILES['url']) && $_FILES['url']['error'] == 0){

        $filename = time() . "_" . $_FILES['url']['name'];
        $tempname = $_FILES['url']['tmp_name'];

        move_uploaded_file(
            $tempname,
            "../assets/uploads/" . $filename
        );
    }

    // Optionally create a login account for this teacher at the same time
    $user_id = "NULL";
    if (isset($_POST['create_login']) && $_POST['create_login'] === '1') {
        $password = $_POST['password'];
        if ($email !== '' && $password !== '') {
            $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");
            if (mysqli_num_rows($check) == 0) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $teacherRoleId = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role_id FROM roles WHERE role_name='Teacher'"))['role_id'];
                // is_verified = 1 because an Admin is creating this account directly
                mysqli_query($conn, "INSERT INTO users (name, email, password, role_id, is_verified)
                    VALUES ('$teacher_name', '$email', '$hashed', $teacherRoleId, 1)");
                $user_id = mysqli_insert_id($conn);
            }
        }
    }

    $sql = "INSERT INTO teachers
    (
        user_id,
        url,
        designation,
        dept_id,
        teacher_name,
        email,
        linkedin_url,
        gender
    )
    VALUES
    (
        $user_id,
        '$filename',
        '$designation',
        '$dept_id',
        '$teacher_name',
        '$email',
        '$linkedin_url',
        '$gender'
    )";

    if(mysqli_query($conn, $sql)){

        $teacher_id = mysqli_insert_id($conn);

        header("Location: portfolio_insert.php?teacher_id=".$teacher_id);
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

    <h2>Add Teacher</h2>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="text"
            name="teacher_name"
            placeholder="Teacher Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
        >

        <input
            type="text"
            name="designation"
            placeholder="Designation"
        >

        <input
            type="text"
            name="linkedin_url"
            placeholder="LinkedIn URL"
        >

        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <select name="dept_id" required>
            <option value="">Select Department</option>

            <?php
            $dept = mysqli_query(
                $conn,
                "SELECT dept_id, dept_name FROM departments"
            );

            while($row = mysqli_fetch_assoc($dept)){
            ?>
                <option value="<?= $row['dept_id']; ?>">
                    <?= htmlspecialchars($row['dept_name']); ?>
                </option>
            <?php } ?>

        </select>

        <label>Teacher Image</label>

        <input
            type="file"
            name="url"
            accept="image/*"
        >

        <div style="margin-bottom:15px;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:normal;">
                <input type="checkbox" id="createLoginCheck" name="create_login" value="1" style="width:auto; margin:0;" onchange="document.getElementById('passwordField').style.display = this.checked ? 'block' : 'none';">
                Also create a login account for this teacher (uses the email above)
            </label>
        </div>

        <div id="passwordField" style="display:none;">
            <input type="password" name="password" placeholder="Login Password">
        </div>

        <button type="submit">
            Save Teacher
        </button>

    </form>

</div>

</body>
</html>