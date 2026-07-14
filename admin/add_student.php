<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$error = "";
$programs = mysqli_query($conn, "SELECT * FROM program");
$existingUsers = mysqli_query($conn, "SELECT u.* FROM users u WHERE u.role_id = (SELECT role_id FROM roles WHERE role_name='Student')
    AND u.user_id NOT IN (SELECT user_id FROM students WHERE user_id IS NOT NULL)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mode       = $_POST['mode'];
    $program_id = intval($_POST['program_id']);
    $batch      = mysqli_real_escape_string($conn, trim($_POST['batch']));
    $roll       = mysqli_real_escape_string($conn, trim($_POST['rollno']));

    if (!$program_id || $batch === '' || $roll === '') {
        $error = "Program, batch, and roll number are required.";
    } else {

        if ($mode === 'existing') {
            // Link an existing Student-role user who doesn't have a student record yet
            $user_id = intval($_POST['user_id']);
            if (!$user_id) {
                $error = "Please select a user.";
            }
        } else {
            // Create a brand new login account for this student, in one step
            $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
            $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
            $password = $_POST['password'];

            if ($name === '' || $email === '' || $password === '') {
                $error = "Name, email, and password are required for a new student account.";
            } else {
                $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");
                if (mysqli_num_rows($check) > 0) {
                    $error = "This email is already registered.";
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $studentRoleId = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role_id FROM roles WHERE role_name='Student'"))['role_id'];

                    // is_verified = 1 because an Admin is creating this account directly
                    mysqli_query($conn, "INSERT INTO users (name, email, password, role_id, is_verified)
                        VALUES ('$name', '$email', '$hashed', $studentRoleId, 1)");
                    $user_id = mysqli_insert_id($conn);
                }
            }
        }

        if (!$error && $user_id) {
            mysqli_query($conn, "INSERT INTO students (user_id, program_id, std_batch, std_rollno)
                VALUES ($user_id, $program_id, '$batch', '$roll')");
            header("Location: students.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body{ font-family: 'Inter', Arial, sans-serif; background:#f4f6f9; }
        .box{ width:92%; max-width:420px; margin:40px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        h2{ text-align:center; color:#0A4F3F; font-family:'Fraunces', serif; }
        select,input{ width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:7px; box-sizing:border-box; }
        button{ width:100%; padding:10px; background:#0F6E56; color:white; border:none; border-radius:7px; font-size:16px; cursor:pointer; }
        button:hover{ background:#219150; }
        .error{ background:#fdecea; color:#c0392b; padding:10px; border-radius:6px; margin-bottom:10px; font-size:14px; }
        .tabs{ display:flex; gap:8px; margin-bottom:15px; }
        .tab-btn{ flex:1; padding:10px; text-align:center; border:1px solid #0F6E56; border-radius:7px; cursor:pointer; color:#0F6E56; font-weight:600; }
        .tab-btn.active{ background:#0F6E56; color:white; }
        .mode-section{ display:none; }
        .mode-section.active{ display:block; }
        .back{ display:block; text-align:center; margin-top:10px; color:#0F6E56; text-decoration:none; }
    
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
    <h2>Add Student</h2>

    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

    <div class="tabs">
        <div class="tab-btn active" onclick="showMode('new')" id="tabNew">Create New Account</div>
        <div class="tab-btn" onclick="showMode('existing')" id="tabExisting">Use Existing Account</div>
    </div>

    <form method="POST">
        <input type="hidden" name="mode" id="modeInput" value="new">

        <!-- NEW ACCOUNT MODE -->
        <div class="mode-section active" id="newSection">
            <input type="text" name="name" placeholder="Full Name">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
        </div>

        <!-- EXISTING ACCOUNT MODE -->
        <div class="mode-section" id="existingSection">
            <select name="user_id">
                <option value="">Select existing Student user</option>
                <?php while($u = mysqli_fetch_assoc($existingUsers)): ?>
                    <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
                <?php endwhile; ?>
            </select>
            <p style="font-size:12px;color:#888;">Only shows Student accounts that don't already have student details.</p>
        </div>

        <select name="program_id" required>
            <option value="">Select Program</option>
            <?php while($p = mysqli_fetch_assoc($programs)): ?>
                <option value="<?= $p['program_id'] ?>"><?= htmlspecialchars($p['program_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="batch" placeholder="Batch (e.g 2022-Fall)" required>
        <input type="text" name="rollno" placeholder="Roll No" required>

        <button type="submit">Save Student</button>
    </form>

    <a class="back" href="students.php">&larr; Back to Students List</a>
</div>

<script>
function showMode(mode) {
    document.getElementById('modeInput').value = mode;
    document.getElementById('tabNew').classList.toggle('active', mode === 'new');
    document.getElementById('tabExisting').classList.toggle('active', mode === 'existing');
    document.getElementById('newSection').classList.toggle('active', mode === 'new');
    document.getElementById('existingSection').classList.toggle('active', mode === 'existing');
}
</script>

</body>
</html>
