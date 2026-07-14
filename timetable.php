<?php
include("db.php");
include("header.php");

$programs = mysqli_query($conn, "SELECT * FROM program");
$selected_program = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;

if ($selected_program) {
    $res = mysqli_query($conn, "SELECT t.*, tc.teacher_name FROM timetable t
        LEFT JOIN teachers tc ON t.teacher_id = tc.teacher_id
        WHERE t.program_id = $selected_program
        ORDER BY FIELD(day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), start_time");
}
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
?>
<style>
.tt-page{ max-width:1000px; margin:50px auto; padding:0 20px; }
.tt-page h1{ font-size:32px; font-weight:700; color:#0F6E56; text-align:center; margin-bottom:25px; }
table{ width:100%; border-collapse:collapse; background:#fff; box-shadow:0 8px 25px rgba(0,0,0,0.08); border-radius:12px; overflow:hidden; }
th{ background:#0F6E56; color:white; padding:10px; }
td{ padding:10px; text-align:center; border-bottom:1px solid #eee; }
</style>

<div class="tt-page">
  <h1>Class Timetable</h1>

  <form method="GET" class="mb-4 text-center">
    <select name="program_id" onchange="this.form.submit()" class="form-select w-auto d-inline-block">
      <option value="">Select Program</option>
      <?php while($p = mysqli_fetch_assoc($programs)): ?>
        <option value="<?= $p['program_id'] ?>" <?= $selected_program==$p['program_id']?'selected':'' ?>><?= htmlspecialchars($p['program_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </form>

  <?php if ($selected_program): ?>
    <div class="table-responsive">
    <table>
      <tr><th>Day</th><th>Time</th><th>Subject</th><th>Teacher</th><th>Room</th></tr>
      <?php if (mysqli_num_rows($res) === 0): ?>
        <tr><td colspan="5">No timetable available for this program yet.</td></tr>
      <?php else: while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= $row['day_of_week'] ?></td>
          <td><?= date('h:i A', strtotime($row['start_time'])) ?> - <?= date('h:i A', strtotime($row['end_time'])) ?></td>
          <td><?= htmlspecialchars($row['subject_name']) ?></td>
          <td><?= htmlspecialchars($row['teacher_name'] ?? '—') ?></td>
          <td><?= htmlspecialchars($row['room'] ?? '—') ?></td>
        </tr>
      <?php endwhile; endif; ?>
    </table>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">Select a program above to view its timetable.</p>
  <?php endif; ?>
</div>

<?php include("footer.php"); ?>
