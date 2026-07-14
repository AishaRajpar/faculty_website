
<?php
session_start();
include('db.php');

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $role_id  = intval($_POST['role_id']);

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Look up the actual role name for the submitted role_id (never trust hardcoded IDs)
        $roleRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role_name FROM roles WHERE role_id=$role_id"));
        $role_name = $roleRow['role_name'] ?? '';

        // Public registration is only allowed for Teacher / Student.
        // Admin accounts must be created directly by an existing Admin.
        if (!in_array($role_name, ['Teacher', 'Student'])) {
            $error = "Invalid role selected.";
        } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "This email is already registered.";
        } else {
            // Hash password for security — never store plain text!
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $verify_token = bin2hex(random_bytes(32));

            $sql = "INSERT INTO users (name, email, password, role_id, is_verified, verify_token)
                    VALUES ('$name', '$email', '$hashed_pw', $role_id, 0, '$verify_token')";

            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);

                // If Teacher → insert into teachers table
                if ($role_name === 'Teacher') {
                    $dept_id = intval($_POST['dept_id']);
                    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
                    mysqli_query($conn,
                        "INSERT INTO teachers (user_id, url, designation, dept_id)
                         VALUES ($user_id, '', '$designation', $dept_id)"
                    );
                }

                // If Student -> insert into students table
                if ($role_name === 'Student') {
                    $prog_id = intval($_POST['program_id']);
                    mysqli_query($conn,
                        "INSERT INTO students (user_id, program_id) VALUES ($user_id, $prog_id)"
                    );
                }

                $verify_link = "http://" . $_SERVER['HTTP_HOST'] . "/faculty_website/verify.php?token=" . $verify_token;

                // Try sending a real email (only works if PHP mail/SMTP is configured on the server)
                @mail($email, "Verify your Faculty Website account",
                    "Hi $name,\n\nPlease verify your account by clicking this link:\n$verify_link\n\nThanks!");

                $success = "Registered successfully! Please verify your email before logging in.<br>
                    <a href='$verify_link' class='btn btn-sm mt-2' style='background:#0F6E56;color:white;'>Click here to verify your account</a>
                    <br><small class='text-muted'>(On a live server this link would be emailed to you automatically. On local XAMPP, click it directly to verify.)</small>";
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
        }
    }
}

// Fetch roles (Teacher/Student only — Admin accounts are not self-registerable) and departments for dropdowns
$roles = mysqli_query($conn, "SELECT * FROM roles WHERE role_name IN ('Teacher','Student')");
$depts = mysqli_query($conn, "SELECT * FROM departments");
$programs = mysqli_query($conn, "SELECT * FROM program");
?>

<?php include 'header.php'; ?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header " style="background:#0F6E56; color:white;"><h5 class="mb-0">Register</h5></div>
        <div class="card-body">

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>

          <form method="POST" id="registerForm">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Role</label>
              <select name="role_id" id="roleSelect" class="form-select" required>
                <option value="">-- Select Role --</option>
                <?php while($r = mysqli_fetch_assoc($roles)): ?>
                  <option value="<?= $r['role_id'] ?>" data-role="<?= htmlspecialchars($r['role_name']) ?>"><?= $r['role_name'] ?></option>
                <?php endwhile; ?>
              </select>
            </div>

            <!-- Teacher-specific fields (shown by JS) -->
            <div id="teacherFields" style="display:none;">
              <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="dept_id" class="form-select">
                  <option value="">-- Select Department --</option>
                  <?php while($d = mysqli_fetch_assoc($depts)): ?>
                    <option value="<?= $d['dept_id'] ?>"><?= $d['dept_name'] ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" placeholder="e.g. Lecturer, Professor">
              </div>
            </div>

            <!-- Student-specific fields -->
            <div id="studentFields" style="display:none;">
              <div class="mb-3">
                <label class="form-label">Program</label>
                <select name="program_id" class="form-select">
                  <option value="">-- Select Program --</option>
                  <?php while($p = mysqli_fetch_assoc($programs)): ?>
                    <option value="<?= $p['program_id'] ?>"><?= $p['program_name'] ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <button type="submit" class="btn w-100" style="background:#0F6E56; color:white;">Register</button>
          </form>
          <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Show/hide extra fields based on role selection using jQuery
$(document).ready(function() {
  $('#roleSelect').on('change', function() {
    var roleName = $(this).find(':selected').data('role');
    $('#teacherFields').toggle(roleName === 'Teacher');
    $('#studentFields').toggle(roleName === 'Student');
  });
});
</script>

<?php include 'footer.php'; ?>