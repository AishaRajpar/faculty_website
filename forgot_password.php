<?php
session_start();
include('db.php');

$error   = "";
$success = "";
$step    = "email"; // email -> reset

// STEP 2: user submitted new password after email was verified
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {

    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $newPassword = $_POST['new_password'];
    $confirm     = $_POST['confirm_password'];

    if (strlen($newPassword) < 6) {
        $error = "Password must be at least 6 characters.";
        $step  = "reset";
    } elseif ($newPassword !== $confirm) {
        $error = "Passwords do not match.";
        $step  = "reset";
    } else {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = '$hashed' WHERE email = '$email'";

        if (mysqli_query($conn, $sql)) {
            $success = "Password updated successfully! You can now <a href='login.php'>login</a>.";
            $step = "done";
        } else {
            $error = "Something went wrong. Please try again.";
            $step  = "reset";
        }
    }

    // keep the verified email available for the reset form on error
    $_SESSION['reset_email'] = $email;
}
// STEP 1: user submitted email to verify it exists
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_email'])) {

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email' LIMIT 1");

    if ($check && mysqli_num_rows($check) > 0) {
        $_SESSION['reset_email'] = $email;
        $step = "reset";
    } else {
        $error = "No account found with that email.";
        $step  = "email";
    }
}
// GET request while mid-flow (e.g. after a reset error) — resume at reset step
elseif (isset($_SESSION['reset_email']) && $step === "email" && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // fresh page load always restarts at step 1 for safety
    unset($_SESSION['reset_email']);
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-sm border-0">

        <div class="card-header text-white" style="background:#0F6E56;">
          <h5 class="mb-0">Forgot Password</h5>
        </div>

        <div class="card-body p-4">

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>

          <?php if ($step === "email"): ?>

            <p class="text-muted small">Enter the email linked to your account. We'll let you set a new password right away.</p>

            <form method="POST">
              <input type="hidden" name="check_email" value="1">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
              </div>
              <button type="submit" class="btn w-100" style="background:#0F6E56; color:white;">
                Continue
              </button>
            </form>

          <?php elseif ($step === "reset"): ?>

            <p class="text-muted small">Email verified. Set your new password below.</p>

            <form method="POST">
              <input type="hidden" name="reset_password" value="1">
              <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['reset_email']) ?>">

              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" minlength="6" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" minlength="6" required>
              </div>
              <button type="submit" class="btn w-100" style="background:#0F6E56; color:white;">
                Update Password
              </button>
            </form>

          <?php endif; ?>

          <p class="mt-3 text-center">
            <a href="login.php">&larr; Back to Login</a>
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
