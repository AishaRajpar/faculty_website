<?php
include("db.php");
include("header.php");
?>

<style>
.news-page {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px;
}

.news-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: #0F6E56;
    text-align: center;
    margin-bottom: 35px;
}

.news-item {
    display: flex;
    gap: 20px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    padding: 20px;
    margin-bottom: 25px;
    align-items: flex-start;
}

.news-item img {
    width: 220px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    flex-shrink: 0;
}

.news-item h3 {
    color: #0F6E56;
    margin-bottom: 8px;
}

.news-item p {
    color: #444;
    line-height: 1.6;
    margin-bottom: 10px;
}

.news-item .meta {
    font-size: 13px;
    color: #999;
}

@media (max-width: 600px) {
    .news-item {
        flex-direction: column;
    }
    .news-item img {
        width: 100%;
        height: 180px;
    }
}
</style>

<div class="news-page">

  <h1>News &amp; Announcements</h1>

  <?php
  $result = mysqli_query($conn, "SELECT * FROM news ORDER BY created_at DESC");
  ?>

  <?php if ($result && mysqli_num_rows($result) > 0): ?>

    <?php while ($n = mysqli_fetch_assoc($result)): ?>
      <div class="news-item">
        <?php if (!empty($n['image'])): ?>
          <img src="assets/uploads/<?= htmlspecialchars($n['image']) ?>" alt="<?= htmlspecialchars($n['title']) ?>">
        <?php endif; ?>
        <div>
          <h3><?= htmlspecialchars($n['title']) ?></h3>
          <p><?= nl2br(htmlspecialchars($n['content'])) ?></p>
          <span class="meta">
            Posted by <?= htmlspecialchars($n['posted_by'] ?? 'Admin') ?> &middot; <?= date('d M Y', strtotime($n['created_at'])) ?>
          </span>
        </div>
      </div>
    <?php endwhile; ?>

  <?php else: ?>
    <p class="text-center text-muted">No announcements posted yet.</p>
  <?php endif; ?>

</div>

<?php include("footer.php"); ?>
