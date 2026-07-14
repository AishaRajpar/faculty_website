<?php
include("db.php");

$message = "";
$success = false;

if (!isset($_GET['token']) || trim($_GET['token']) === '') {
    $message = "Invalid verification link.";
} else {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $result = mysqli_query($conn, "SELECT user_id FROM users WHERE verify_token = '$token' AND is_verified = 0");

    if (mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "UPDATE users SET is_verified = 1, verify_token = NULL WHERE verify_token = '$token'");
        $message = "Your email has been verified! You can now log in.";
        $success = true;
    } else {
        // Already verified or invalid token
        $message = "This link is invalid or has already been used.";
    }
}
?>

<?php include("header.php"); ?>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-5 text-center">
      <div class="card shadow-sm border-0 p-4">
        <?php if ($success): ?>
          <div class="alert alert-success"><?= $message ?></div>
          <a href="login.php" class="btn" style="background:#0F6E56; color:white;">Go to Login</a>
        <?php else: ?>
          <div class="alert alert-warning"><?= $message ?></div>
          <a href="login.php" class="btn btn-secondary">Back to Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include("footer.php"); ?>
