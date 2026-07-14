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
    width: 70px;              /* better size */
    height: 70px;

}

/* TITLE  */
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
// pagination setup
$limit = 6; // books per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// total books
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$total_row = mysqli_fetch_assoc($total_query);
$total_books = $total_row['total'];

$total_pages = ceil($total_books / $limit);

// fetch limited books
$books = mysqli_query($conn, "SELECT * FROM books LIMIT $offset, $limit");
?>
<!-- books -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library - Faculty Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   
<style>
        .pagination .page-link {
    border-radius: 8px;
    margin: 0 3px;
}
</style>
</head>
<body>
<div class="container my-5">
    <h1 class="mb-5 text-center">Library Books</h1>

    <div class="row g-4">
        <?php
     
        while($book = mysqli_fetch_assoc($books)): ?>
            
            <div class="col-md-4 d-flex">
                <div class="card book-card shadow-sm w-100">

                    <div class="card-body d-flex flex-column">
                        
                        <!-- Book Name -->
                        <h5 class="card-title">
                            <?= $book['book_name'] ?>
                        </h5>

                        <!-- Author -->
                        <p class="text-muted mb-2">
                            by <?= $book['author_name'] ?>
                        </p>

                        <!-- Description -->
                        <p class="card-text flex-grow-1">
                            <?= $book['book_description'] ?>
                        </p>

                        <!-- Quantity-->
                        <span class="badge bg-success mt-auto">
                            Available: <?= $book['quantity'] ?>
                        </span>

                    </div>

                </div>
            </div>

        <?php endwhile; ?>
    </div>
</div>
<nav class="mt-5">
  <ul class="pagination justify-content-center">

    <!-- Previous -->
    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
      <a class="page-link" href="?page=<?= $page-1 ?>">Previous</a>
    </li>

    <!-- Page Numbers -->
    <?php for($i = 1; $i <= $total_pages; $i++): ?>
      <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>

    <!-- Next -->
    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
      <a class="page-link" href="?page=<?= $page+1 ?>">Next</a>
    </li>

  </ul>
</nav>
<?php include("footer.php"); ?>