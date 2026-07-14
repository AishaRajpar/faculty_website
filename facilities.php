<div class="heading">
    <img src="facu..png" style="width:100px;">
    <h1>Faculty of Engineering and Technology</h1>
</div>


<style>
 .heading {
    display: flex;
    align-items: center;      
    justify-content: center;  
    gap: 15px;               
    background: #000;
    padding: 10px 20px;
    color: white;
    height:120px;
}

/* LOGO FIX */
.heading img {
    width: 70px;           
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

<?php
include("db.php");
session_start();
?>
<?php include("header.php"); 
$query="SELECT * FROM facilities";
$result=mysqli_query($conn,$query);
?>
<style>
    .facility-card {
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s ease;
}

.facility-card:hover {
    transform: translateY(-5px);
}

/* equal image size */
.facility-img {
    height: 200px;
    object-fit: cover;
}

/* make all cards equal height */
.card-body {
    display: flex;
    flex-direction: column;
}
</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities - Faculty Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link href="/faculty_website/assets/css/style.css" rel="stylesheet"> -->
</head>
<body>

<div class="container my-5">
    <h1 class="mb-4 text-center">Our Facilities</h1>

    <div class="row g-4">
        <?php while($facility = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 d-flex">
                <div class="card facility-card shadow-sm w-100">

                    <img src="<?= $facility['facility_img'] ?>" 
                         class="card-img-top facility-img" 
                         alt="<?= $facility['facility_name'] ?>">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $facility['facility_name'] ?></h5>

                        <p class="card-text flex-grow-1">
                            <?= $facility['facility_description'] ?>
                        </p>
                       
                    <?php
                        $name = strtolower($facility['facility_name']);

                        if ($name == 'seminar library'):
                        ?>
                            <a href="library.php" class="btn mt-auto" style="background:#0F6E56; color:white;">
                                Explore →
                            </a>
                        <?php else: ?>
                            <span class="btn btn-secondary mt-auto disabled">
                                Explore →
                            </span>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include("footer.php"); ?>



