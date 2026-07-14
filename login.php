<?php
session_start();
include('db.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    
    // GET USER + ROLE

    $sql = "SELECT u.*, r.role_name
            FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE u.email = '$email'
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

       
        // VERIFY PASSWORD
      
        if (password_verify($password, $user['password'])) {

            // EMAIL VERIFICATION CHECK
            if (isset($user['is_verified']) && $user['is_verified'] == 0) {
                $error = "Please verify your email before logging in. Check the verification link sent when you registered.";
            } else {

            // Track last login (used to show "new since your last visit" notifications)
            mysqli_query($conn, "UPDATE users SET last_login = NOW() WHERE user_id = {$user['user_id']}");

            
            // SESSION SET
         
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['role']     = $user['role_name'];
            $_SESSION['role_id']  = $user['role_id'];
            $_SESSION['last_login'] = $user['last_login']; // previous login time, for notifications

            
            // TEACHER EXTRA SESSION
          
            if ($user['role_name'] === 'Teacher') {

                $tid = mysqli_query($conn,
                    "SELECT teacher_id FROM teachers WHERE user_id = {$user['user_id']}");

                $t = mysqli_fetch_assoc($tid);

                $_SESSION['teacher_id'] = $t['teacher_id'] ?? null;
            }

          
            // DEAN CHECK
        
            $is_dean = false;

            $checkDean = mysqli_query($conn,
                "SELECT * FROM dean WHERE user_id = {$user['user_id']}");

            if ($checkDean && mysqli_num_rows($checkDean) > 0) {
                $is_dean = true;
            }

            $_SESSION['is_dean'] = $is_dean;

            // REMEMBER ME (stores email only, never the password)
            if (isset($_POST['remember'])) {
                setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), "/");
            } else {
                setcookie('remember_email', '', time() - 3600, "/");
            }

           
            // REDIRECT LOGIC 
           
          if ($user['role_name'] === 'Teacher') {

    $page = '/faculty_website/admin/teacher_panel.php';

} elseif ($user['role_name'] === 'Student') {

    $page = '/faculty_website/assets/student/dashboard.php';

} else {

    $page = '/faculty_website/admin/dashboard.php';
}

header("Location: $page");
exit;

            } // end email-verified check

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "No account found with that email.";
    }
}
?>

<?php
$remembered_email = $_COOKIE['remember_email'] ?? '';
?>

<?php include 'header.php'; ?>
<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow border-0" style="border-radius:12px; overflow:hidden;">

       <div class="card-header text-white text-center py-4" style="background:#0F6E56;">
          <h4 class="mb-0">🔐 Welcome Back</h4>
          <p class="mb-0 small" style="opacity:0.85;">Login to your Faculty Website account</p>
        </div>

        <div class="card-body p-4">

          <?php if ($error): ?>
            <div class="alert alert-danger py-2">
              <?= $error ?>
            </div>
          <?php endif; ?>

          <form method="POST">

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($remembered_email) ?>" required autofocus>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" <?= $remembered_email ? 'checked' : '' ?>>
                <label class="form-check-label small" for="rememberMe">Remember me</label>
              </div>
              <a href="forgot_password.php" class="small" style="color:#0F6E56;">Forgot password?</a>
            </div>

           <button type="submit" class="btn w-100" style="background:#0F6E56; color:white;">
    Login
</button>

          </form>

          <p class="mt-3 text-center mb-0">
            Don't have an account? <a href="register.php" style="color:#0F6E56; font-weight:500;">Register</a>
          </p>

        </div>

      </div>

    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

