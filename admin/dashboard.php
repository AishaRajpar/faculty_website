<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$name = $_SESSION['name'];
$role = $_SESSION['role'];
$is_dean = $_SESSION['is_dean'] ?? false;

include("../db.php");
include("../header.php");

$total_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM teachers"))['c'];
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM students"))['c'];
$total_programs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM program"))['c'];
$total_news     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM news"))['c'];
$total_events   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM events"))['c'];
$unread_msgs    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM messages WHERE is_read = 0"))['c'];

?>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
}

h1, h2, h3, .sidebar h2{
    font-family: 'Fraunces', serif;
}

/* MAIN LAYOUT */
.dashboard-container{
    display:flex;
    min-height: calc(100vh - 100px);
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    background: linear-gradient(180deg, #0F6E56, #0b4f3e);
    color:white;
    padding:25px 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar h2{
    text-align:center;
    margin-bottom:10px;
    font-size:22px;
    letter-spacing:1px;
}

.sidebar p{
    text-align:center;
    margin-bottom:25px;
    font-size:14px;
    opacity:0.9;
}

/* LINKS */
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:8px;
    background: rgba(255,255,255,0.08);
    transition: all 0.3s ease;
    font-size:14px;
}

.sidebar a:hover{
    background:#EF9F27;
    color:#000;
    transform: translateX(5px);
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
}

/* HEADER */
.content h1{
    font-size:28px;
    color:#0A4F3F; font-family:'Fraunces', serif;
    margin-bottom:5px;
}

.content p{
    color:#666;
}

/* WELCOME BOX */
.content h3{
    margin-top:15px;
    color:#0F6E56;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap:20px;
    margin-top:30px;
}

/* SINGLE CARD */
.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
    border-top:3px solid #0F6E56;
}

.card:hover{
    transform: translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.card h3{
    margin-bottom:10px;
    color:#0F6E56;
}

.card p{
    color:#777;
    font-size:14px;
}

/* RESPONSIVE */
@media (max-width:768px){

    .dashboard-container{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
        text-align:center;
    }

    .sidebar a{
        display:inline-block;
        margin:5px;
    }

    .cards{
        grid-template-columns:1fr;
    }
}
</style>

<div class="dashboard-container">

    <div class="sidebar">

        <h2>Dean Panel</h2>

        <p><?= htmlspecialchars($name) ?></p>

        <a href="teachers.php">Manage Teachers</a>
        <a href="students.php">Manage Students</a>
        <a href="programs.php">Manage Programs</a>
        <a href="news.php">Manage News</a>
        <a href="events.php">Manage Events</a>
        <a href="messages.php">Contact Messages</a>
        <a href="timetable.php">Manage Timetable</a>
        <a href="attendance.php">Mark Attendance</a>
        <a href="assignments.php">Manage Assignments</a>
        <a href="results.php">Manage Results</a>

    </div>

    <div class="content">

        <h1>Dashboard</h1>

        <p>Welcome, <?= htmlspecialchars($name) ?></p>

        <?php if($is_dean): ?>
            <h3>Dean Dashboard</h3>
            <p>You can manage Teachers, Students, and News.</p>
        <?php else: ?>
            <h3>Admin Dashboard</h3>
            <p>Faculty Management System</p>
        <?php endif; ?>

        <div class="cards">

            <a href="teachers.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $total_teachers ?></h3>
                    <p>Teachers</p>
                </div>
            </a>

            <a href="students.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $total_students ?></h3>
                    <p>Students</p>
                </div>
            </a>

            <a href="programs.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $total_programs ?></h3>
                    <p>Programs</p>
                </div>
            </a>

            <a href="news.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $total_news ?></h3>
                    <p>News Posts</p>
                </div>
            </a>

            <a href="events.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $total_events ?></h3>
                    <p>Events</p>
                </div>
            </a>

            <a href="messages.php" style="text-decoration:none;">
                <div class="card">
                    <h3><?= $unread_msgs ?></h3>
                    <p>Unread Messages</p>
                </div>
            </a>

        </div>

    </div>

</div>

<?php include("../footer.php"); ?>