
<footer class="site-footer" style="background:#0A4F3F; color:white; font-family:'Inter', sans-serif; margin-top:60px; padding:40px 0 20px;">

  <div class="container">

    <div class="row">

      <!-- About -->
      <div class="col-md-4 mb-3">
        <h5 style="font-family:'Fraunces', serif; color:#fff;">🎓 Faculty Website</h5>
        <p style="font-size:14px; color:#bcd4cb;">
          Faculty of Engineering &amp; Technology<br>
          Simple and professional system.
        </p>
      </div>

      <!-- Links -->
      <div class="col-md-3 mb-3">
        <h6 style="color:#EF9F27; letter-spacing:0.04em; text-transform:uppercase; font-size:12px;">Links</h6>
        <ul style="list-style:none; padding:0; font-size:14px;">
          <li class="mb-1"><a href="/faculty_website/index1.php" style="color:#dcece6; text-decoration:none;">Home</a></li>
          <li class="mb-1"><a href="/faculty_website/teachers.php" style="color:#dcece6; text-decoration:none;">Teachers</a></li>
          <li class="mb-1"><a href="/faculty_website/news.php" style="color:#dcece6; text-decoration:none;">News</a></li>
          <li class="mb-1"><a href="/faculty_website/facilities.php" style="color:#dcece6; text-decoration:none;">Facilities</a></li>
          <li class="mb-1"><a href="/faculty_website/login.php" style="color:#dcece6; text-decoration:none;">Login</a></li>
        </ul>
      </div>

      <!-- Departments -->
      <div class="col-md-3 mb-3">
        <h6 style="color:#EF9F27; letter-spacing:0.04em; text-transform:uppercase; font-size:12px;">Departments</h6>
        <ul style="list-style:none; padding:0; font-size:14px;">

          <?php
          $dept_footer = mysqli_query($conn, "SELECT dept_id, dept_name FROM departments LIMIT 5");

          if ($dept_footer && mysqli_num_rows($dept_footer) > 0) {
              while ($d = mysqli_fetch_assoc($dept_footer)) {
                  echo "<li class='mb-1'>
                          <a href='/faculty_website/index1.php?id={$d['dept_id']}' style='color:#dcece6; text-decoration:none;'>
                            {$d['dept_name']}
                          </a>
                        </li>";
              }
          } else {
              echo "<li>No Departments</li>";
          }
          ?>

        </ul>
      </div>

      <!-- Contact -->
      <div class="col-md-2 mb-3">
        <h6 style="color:#EF9F27; letter-spacing:0.04em; text-transform:uppercase; font-size:12px;">Contact</h6>
        <p style="font-size:14px; color:#bcd4cb;">
          Jamshoro<br>
          +92-22-2772372<br>
          info@usindh.edu.pk
        </p>
      </div>

    </div>

    <hr style="border-color:rgba(255,255,255,0.15);">

    <p style="text-align:center; font-size:13px; color:#9ab8ac;">
      &copy; <?= date('Y') ?> Faculty Website
    </p>

  </div>

</footer>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/faculty_website/assets/js/main.js"></script>

</body>
</html>