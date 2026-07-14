<div class="heading">
    <img src="facu..png" style="width:100px;">
    <h1>Faculty of Engineering and Technology</h1>
</div>

<style>
 .heading {
    display: flex;
    align-items: center;      /* vertical center */
    justify-content: center;  /* horizontal center */
    gap: 15px;                /* space between logo and text */
    background: #000;
    padding: 10px 20px;
    color: white;
    height:120px;
}

/* LOGO FIX */
.heading img {
    width: 70px;              /* better size */
    height: 70px;

}

/* TITLE FIX */
.heading h1 {
    font-size: 22px;
    font-weight: 600;
    margin: 0;
    color: white;
    text-align: center;
}
</style>
<?php include( "db.php"); ?>
<?php include("header.php"); ?>
<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query = "SELECT * FROM teachers WHERE teacher_name LIKE '%$safe_search%' OR designation LIKE '%$safe_search%'";
} else {
    $query = "SELECT * FROM teachers";
}

$result = mysqli_query($conn, $query);
?>

<div class="container my-5">
    <h1 class="mb-4 text-center">Our Faculty Members</h1>

    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search by name or designation..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn" style="background:#0F6E56; color:white;">Search</button>
            </form>
        </div>
    </div>

    <?php if ($search !== '' && mysqli_num_rows($result) === 0): ?>
        <p class="text-center text-muted">No teachers found matching "<?= htmlspecialchars($search) ?>".</p>
    <?php endif; ?>

    <div class="row g-4">

        <?php while($teachers = mysqli_fetch_assoc($result)): ?>

            <div class="col-md-4 d-flex">
                <div class="card teacher-card shadow-sm w-100">

                <a href="portfolio.php?id=<?= $teachers['teacher_id'] ?>">
                    <img src="assets/uploads/<?= $teachers['url'] ?>" 
                    class="card-img-top"
                    alt="<?= $teachers['teacher_name'] ?>"
                    style="height:300px; object-fit:cover;">
                </a>

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            <?= $teachers['teacher_name'] ?>
                        </h5>

                        <p class="card-text">
                            <?= $teachers['designation'] ?>   
                        </p>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>

    </div>
</div>

<?php include("footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>