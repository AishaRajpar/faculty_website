<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.php");
$dept_result    = mysqli_query($conn, "SELECT dept_id, dept_name FROM departments");
$program_result = mysqli_query($conn, "SELECT program_id, program_name FROM program");

// NOTIFICATIONS: count news/events posted since this user's last login
$notif_count = 0;
if (isset($_SESSION['user_id'])) {
    $since = $_SESSION['last_login'] ?? '2000-01-01 00:00:00';
    $safe_since = mysqli_real_escape_string($conn, $since);
    $n1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM news WHERE created_at > '$safe_since'"))['c'] ?? 0;
    $n2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM events WHERE created_at > '$safe_since'"))['c'] ?? 0;
    $notif_count = $n1 + $n2;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty Website</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Shared theme -->
  <link href="/faculty_website/assets/css/theme.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: #F6F8F6;
    }

    .navbar {
      background: #0A4F3F ;
      padding-top: 14px;
      padding-bottom: 0;
    }
    .navbar-nav .nav-link {
      color: #fff;
    }
    .navbar-nav .nav-link {
  border-bottom: 3px solid transparent;
}

.navbar-nav .nav-link:hover {
  border-bottom-color: #EF9F27;
}

.navbar-nav .nav-link:focus,
.navbar-nav .nav-link:active {
  border-bottom-color: #EF9F27;
  outline: none;
  box-shadow: none;
}

.navbar-toggler {
  border-color: rgba(255,255,255,0.4);
}
.navbar-toggler-icon {
  filter: invert(1) grayscale(100%) brightness(200%);
}
.navbar-toggler:focus {
  box-shadow: 0 0 0 3px rgba(239,159,39,0.4);
}

@media (max-width: 991px) {
  .navbar { padding-bottom: 14px; }
  .navbar-collapse { padding-top: 10px; }
  .navbar-nav .nav-link { padding: 10px 4px; border-bottom: none; }
  .navbar-nav .nav-item { border-bottom: 1px solid rgba(255,255,255,0.1); }
}

@media (max-width: 576px) {
  .navbar-brand { font-size: 18px; }
  h1, .page-heading { font-size: 26px !important; }
}
  </style>
</head>

<body>

<div class="letterhead-rule"></div>

<nav class="navbar navbar-expand-lg">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand text-white" href="/faculty_website/index1.php">
      🎓 Faculty Website
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      <!-- LEFT MENU -->
      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/index1.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/teachers.php">Teachers</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/news.php">News</a>
        </li>

        <!-- Departments -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Departments
          </a>

          <ul class="dropdown-menu">
            <?php if ($dept_result && mysqli_num_rows($dept_result) > 0): ?>
              <?php while ($dept = mysqli_fetch_assoc($dept_result)): ?>
                <li>
                  <a class="dropdown-item" href="/faculty_website/index1.php?id=<?= $dept['dept_id'] ?>">
                    <?= htmlspecialchars($dept['dept_name']) ?>
                  </a>
                </li>
              <?php endwhile; ?>
            <?php else: ?>
              <li><span class="dropdown-item">No Departments</span></li>
            <?php endif; ?>
          </ul>
        </li>

        <!-- Programs -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Programs
          </a>

          <ul class="dropdown-menu">
            <?php if ($program_result && mysqli_num_rows($program_result) > 0): ?>
              <?php while ($program = mysqli_fetch_assoc($program_result)): ?>
                <li>
                  <a class="dropdown-item" href="/faculty_website/index1.php?id=<?= $program['program_id'] ?>">
                    <?= htmlspecialchars($program['program_name']) ?>
                  </a>
                </li>
              <?php endwhile; ?>
            <?php else: ?>
              <li><span class="dropdown-item">No Programs</span></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/facilities.php">Facilities</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/events.php">Events</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/faculty_website/contact.php">Contact</a>
        </li>

      </ul>


      <!-- RIGHT MENU -->
<ul class="navbar-nav ms-auto">

<?php if (isset($_SESSION['user_id'])): ?>

<?php
$role = strtolower($_SESSION['role']);

// role-based routing
if ($role == 'admin') {
    $dashboard = "/faculty_website/admin/dashboard.php";
} elseif ($role == 'teacher') {
    $dashboard = "/faculty_website/admin/teacher_panel.php";
} elseif ($role == 'student') {
    $dashboard = "/faculty_website/assets/student/dashboard.php";
} else {
    $dashboard = "/faculty_website/admin/dashboard.php";
}
?>

<li class="nav-item dropdown">
  <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
    🔔
    <?php if ($notif_count > 0): ?>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px;">
        <?= $notif_count ?>
      </span>
    <?php endif; ?>
  </a>
  <ul class="dropdown-menu dropdown-menu-end">
    <?php if ($notif_count > 0): ?>
      <li><span class="dropdown-item-text small text-muted">You have <?= $notif_count ?> new update(s)</span></li>
      <li><a class="dropdown-item" href="/faculty_website/news.php">📰 View News</a></li>
      <li><a class="dropdown-item" href="/faculty_website/events.php">📅 View Events</a></li>
    <?php else: ?>
      <li><span class="dropdown-item-text small text-muted">No new updates</span></li>
    <?php endif; ?>
  </ul>
</li>

<li class="nav-item">
  <a class="nav-link" href="<?= $dashboard ?>">
    <?= $_SESSION['name'] ?> (<?= ucfirst($role) ?>)
  </a>
</li>

<li class="nav-item">
  <a class="nav-link text-warning" href="/faculty_website/log.php">Logout</a>
</li>

<?php else: ?>

<li class="nav-item"><a class="nav-link" href="/faculty_website/login.php">Login</a></li>
<li class="nav-item"><a class="nav-link" href="/faculty_website/register.php">Register</a></li>

<?php endif; ?>

</ul>

    </div>
  </div>
</nav>