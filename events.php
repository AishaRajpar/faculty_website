<?php
include("db.php");
include("header.php");

$upcoming = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$past     = mysqli_query($conn, "SELECT * FROM events WHERE event_date < CURDATE() ORDER BY event_date DESC");
?>

<style>
.events-page { max-width: 1000px; margin: 50px auto; padding: 0 20px; }
.events-page h1 { font-size: 32px; font-weight: 700; color: #0F6E56; text-align: center; margin-bottom: 15px; }
.section-label { font-size: 18px; font-weight: 600; color: #2c3e50; margin: 30px 0 15px; }

.event-item {
    display: flex; gap: 20px; background: #fff; border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08); padding: 20px; margin-bottom: 20px; align-items: flex-start;
}
.event-item.past { opacity: 0.65; }
.event-item img { width: 180px; height: 130px; object-fit: cover; border-radius: 10px; flex-shrink: 0; }
.event-date-badge {
    background:#0F6E56; color:white; border-radius:10px; padding:10px 14px;
    text-align:center; min-width:70px; flex-shrink:0;
}
.event-date-badge .day { font-size:22px; font-weight:700; display:block; }
.event-date-badge .month { font-size:12px; text-transform:uppercase; }
.event-item h3 { color: #0F6E56; margin-bottom: 6px; }
.event-item p { color: #444; margin-bottom: 6px; }
.event-item .meta { font-size: 13px; color: #999; }

@media (max-width: 600px) {
    .event-item { flex-direction: column; }
    .event-item img { width: 100%; height: 160px; }
}
</style>

<div class="events-page">

  <h1>Events &amp; Calendar</h1>

  <div class="section-label">Upcoming Events</div>

  <?php if ($upcoming && mysqli_num_rows($upcoming) > 0): ?>
    <?php while ($e = mysqli_fetch_assoc($upcoming)): ?>
      <div class="event-item">
        <div class="event-date-badge">
          <span class="day"><?= date('d', strtotime($e['event_date'])) ?></span>
          <span class="month"><?= date('M', strtotime($e['event_date'])) ?></span>
        </div>
        <?php if (!empty($e['image'])): ?>
          <img src="assets/uploads/<?= htmlspecialchars($e['image']) ?>" alt="<?= htmlspecialchars($e['title']) ?>">
        <?php endif; ?>
        <div>
          <h3><?= htmlspecialchars($e['title']) ?></h3>
          <p><?= nl2br(htmlspecialchars($e['description'])) ?></p>
          <span class="meta">
            <?= date('d M Y', strtotime($e['event_date'])) ?>
            <?= $e['event_time'] ? ' &middot; ' . date('h:i A', strtotime($e['event_time'])) : '' ?>
            <?= $e['location'] ? ' &middot; ' . htmlspecialchars($e['location']) : '' ?>
          </span>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-center text-muted">No upcoming events.</p>
  <?php endif; ?>

  <div class="section-label">Past Events</div>

  <?php if ($past && mysqli_num_rows($past) > 0): ?>
    <?php while ($e = mysqli_fetch_assoc($past)): ?>
      <div class="event-item past">
        <div class="event-date-badge" style="background:#999;">
          <span class="day"><?= date('d', strtotime($e['event_date'])) ?></span>
          <span class="month"><?= date('M', strtotime($e['event_date'])) ?></span>
        </div>
        <div>
          <h3><?= htmlspecialchars($e['title']) ?></h3>
          <span class="meta"><?= date('d M Y', strtotime($e['event_date'])) ?></span>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-center text-muted">No past events yet.</p>
  <?php endif; ?>

</div>

<?php include("footer.php"); ?>
