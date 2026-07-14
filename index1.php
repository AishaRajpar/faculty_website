<div class="heading">
    <img src="facu..png" style="width:100px;">
    <h1>Faculty of Engineering and Technology</h1>
</div>
<?php include( "db.php"); ?>
<?php include("header.php"); ?>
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


.heading h1 {
    font-size: 22px;
    font-weight: 600;
    margin: 0;
    color: white;
    text-align: center;
}
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f5f7fb;
}

/* ===== HERO SLIDER ===== */
.hero-slider {
    width: 100%;
    height: 85vh;
    overflow: hidden;
    position: relative;
    
}

.slider-track {
    display: flex;
    height: 100%;
    transition: transform 0.8s ease-in-out;
}

.slide {
    min-width: 100%;
    height: 100%;
    position: relative;
}

/* IMAGE */
.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.05);
    transition: transform 6s ease;
}

.slide.active img {
    transform: scale(1);
}

/* OVERLAY (Glass Effect) */
.overlay {
    position: absolute;
    bottom: 60px;
    left: 60px;
    color: white;
    backdrop-filter: blur(10px);
    background: rgba(0,0,0,0.35);
    padding: 25px 35px;
    border-radius: 16px;
    max-width: 500px;
    animation: fadeUp 1s ease;
}

.overlay h1 {
    font-size: 42px;
    font-weight: 600;
}

/* BUTTON STYLE */
.overlay button {
    margin-top: 15px;
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    background:#0F6E56;
     
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.overlay button:hover {
  background:#0F6E56;
}

/* ===== ANIMATIONS ===== */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== DOT INDICATORS ===== */
.dots {
    position: absolute;
    bottom: 20px;
    right: 40px;
    display: flex;
    gap: 10px;
}

.dot {
    width: 10px;
    height: 10px;
    background: rgba(255,255,255,0.5);
    border-radius: 50%;
    cursor: pointer;
    transition: 0.3s;
}

.dot.active {
    background: white;
    transform: scale(1.4);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .overlay {
        left: 30px;
        bottom: 40px;
    }

    .overlay h1 {
        font-size: 32px;
    }
}


.about {
    background: #ffffff;
    padding: 60px 30px;
    margin: 50px auto;
    max-width: 1100px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    font-family: 'Poppins', sans-serif;
}

/* Title */
.about h1 {
    font-size: 36px;
    font-weight: 700;
  
    color:#0F6E56;
    text-align: center;
    margin-bottom: 20px;
    position: relative;
}

/* underline effect */
.about h1::after {
    content: "";
    width: 100px;
    height: 4px;
  
    display: block;
    margin: 10px auto 0;
    border-radius: 5px;
}

/* subtitle */
.about .lead {
    font-size: 18px;
    color: #555;
    text-align: center;
    margin-bottom: 30px;
}

/* paragraph styling */
.about p {
    font-size: 16px;
    line-height: 1.8;
    color: #333;
    margin-bottom: 15px;
    text-align: justify;
}

/* hover effect  */
.about:hover {
    transform: translateY(-3px);
    transition: 0.3s ease;
}

/* responsive */
@media (max-width: 768px) {
    .about {
        padding: 30px 20px;
    }

    .about h1 {
        font-size: 26px;
    }

    .about p {
        font-size: 15px;
    }
}


/* dean image */
.dean-section {
    max-width: 600px;
    margin: 60px auto;
    text-align: center;
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

/* hover effect */
.dean-section:hover {
    transform: translateY(-5px);
}

/* image styling */
.dean-img {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 50%;
    /* border: 5px solid #0d6efd; */
    border:5px solid #0F6E56;;

    margin-bottom: 20px;
}

/* heading styles */
.dean-section h3 {
   
    color:#0F6E56;;
    font-size: 20px;
    margin-bottom: 10px;
}

.dean-section h2 {
    font-size: 26px;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}

.dean-section p {
    color: #666;
    font-size: 16px;
}

/* NEWS SECTION */
.news-section {
    max-width: 1100px;
    margin: 50px auto;
    padding: 0 20px;
}

.news-section h1 {
    font-size: 32px;
    font-weight: 700;
    color: #0F6E56;
    text-align: center;
    margin-bottom: 30px;
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.news-card {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.14);
}

.news-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.news-card-body {
    padding: 18px;
}

.news-card-body h4 {
    color: #0F6E56;
    font-size: 18px;
    margin-bottom: 8px;
}

.news-card-body p {
    color: #555;
    font-size: 14px;
    line-height: 1.5;
}

.news-date {
    display: block;
    margin-top: 10px;
    font-size: 12px;
    color: #999;
}

.news-more {
    display: block;
    text-align: center;
    margin-top: 25px;
}

.news-more a {
    color: #0F6E56;
    font-weight: 600;
    text-decoration: none;
}

.news-more a:hover {
    text-decoration: underline;
}
</style>

<?php $dept_id = isset($_GET['dept_id']) ? $_GET['dept_id'] : 1;
$query = "SELECT * FROM departments WHERE dept_id = $dept_id";
$result = mysqli_query($conn, $query);
$dept = mysqli_fetch_assoc($result);
?>


<div class="hero-slider">
    <div class="slider-track">
     <!-- STATIC SLIDE -->
        <div class="slide active">
            <img src="assets/uploads/faculty.jpg">
            <div class="overlay">
                <h1>Faculty of Engineering & Technology</h1>
                <p>Welcome to our Faculty Website</p>
                <button>Explore</button>
            </div>
        </div>
    

    <?php
    $query = "SELECT * FROM departments";
    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="slide">
            <img src="assets/uploads/<?php echo $row['dept_image']; ?>" alt="">
            <div class="overlay">
                <h1><?php echo $row['dept_name']; ?></h1>
                 <p>Explore programs and opportunities in this department.</p>
                <button>Explore</button>
            </div>
        </div>
    <?php } ?>

    </div>
</div>


<!-- about -->
<div class="about container py-5">

  <h1 class="text-center mb-4">Faculty of Engineering and Technology</h1>

  <p class="lead text-center">
    Welcome to Faculty of Engineering & Technology
  </p>

  <div class="mt-4">
    <p>
      Faculty of Engineering and Technology is composed of an Institute and six departments: 
      Prof. A. H. S. Bukhari Institute of Information and Communication Technology, Department of Electronics Engineering, 
      Department of Telecommunication Engineering, Department of Information Technology, Department of Software Engineering, 
      Department of Telemedicine and e-Health and Department of Industrial Electronics Engineering.
   
      The Institute offers MS/MPhil programs in Electronics, Telecommunications, IT, Software Engineering and PhD in IT. 
      Currently over 300 students are enrolled in postgraduate programs.
  
      Undergraduate programs include BS Electronics Engineering, BS Telecommunication Engineering, BS IT and BS Software Engineering, 
      all accredited by PEC and NCEAC.
    
      The faculty has highly qualified staff, modern labs, digital libraries (IEEE, ACM, Springer), and a research journal (USJICT). 
      It also supports innovation through Technology Incubation Center and Industry Liaison Desk.

      The mission of FET is to provide quality education through modern teaching and research, 
      producing skilled professionals in Engineering and Technology fields.
</p>
    
  </div>

</div>


<!-- Latest News -->
<div class="news-section">

  <h1>Latest News &amp; Announcements</h1>

  <?php
  $news_result = mysqli_query($conn, "SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
  ?>

  <?php if ($news_result && mysqli_num_rows($news_result) > 0): ?>
    <div class="news-grid">
      <?php while ($n = mysqli_fetch_assoc($news_result)): ?>
        <div class="news-card">
          <?php if (!empty($n['image'])): ?>
            <img src="assets/uploads/<?= htmlspecialchars($n['image']) ?>" alt="<?= htmlspecialchars($n['title']) ?>">
          <?php endif; ?>
          <div class="news-card-body">
            <h4><?= htmlspecialchars($n['title']) ?></h4>
            <p><?= htmlspecialchars(mb_strimwidth($n['content'], 0, 120, '...')) ?></p>
            <span class="news-date"><?= date('d M Y', strtotime($n['created_at'])) ?></span>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="news-more">
      <a href="news.php">View all news &rarr;</a>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No announcements yet.</p>
  <?php endif; ?>

</div>


<!-- Dean about -->
<div class="dean-section">

  <img src="dean_img.jpeg" alt="Dean's Message" class="dean-img">

  <h3>Greetings</h3>
  <h2>Prof. Dr. Lachman Das Dhomeja</h2>
  <p>Dean, Faculty of Engineering & Technology</p>

</div>


<?php include("footer.php"); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script>
let index = 0;
const slides = document.querySelectorAll(".slide");
const track = document.querySelector(".slider-track");

function showSlide(i) {
    track.style.transform = `translateX(-${i * 100}%)`;

    slides.forEach(s => s.classList.remove("active"));
    slides[i].classList.add("active");

    updateDots(i);
}

function nextSlide() {
    index = (index + 1) % slides.length;
    showSlide(index);
}

window.onload = function () {
    if (slides.length > 0) {
        slides[0].classList.add("active");
        showSlide(0);
    }
};

let interval = setInterval(nextSlide, 4000);

/* pause on hover */
document.querySelector(".hero-slider").addEventListener("mouseenter", () => {
    clearInterval(interval);
});

document.querySelector(".hero-slider").addEventListener("mouseleave", () => {
    interval = setInterval(nextSlide, 4000);
});

/* dots */
const dotsContainer = document.createElement("div");
dotsContainer.classList.add("dots");
document.querySelector(".hero-slider").appendChild(dotsContainer);

slides.forEach((_, i) => {
    const dot = document.createElement("div");
    dot.classList.add("dot");
    dot.addEventListener("click", () => {
        index = i;
        showSlide(index);
    });
    dotsContainer.appendChild(dot);
});

function updateDots(i) {
    document.querySelectorAll(".dot").forEach(d => d.classList.remove("active"));
    if (document.querySelectorAll(".dot")[i]) {
        document.querySelectorAll(".dot")[i].classList.add("active");
    }
}
</script>