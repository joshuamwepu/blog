<?php 
$pageTiltle = "Home";
include __DIR__ . '/includes/header.php';

?>


<!-- ====== Image Slider Start ====== -->
<div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="3"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/images/w1.jpg" class="d-block w-100 slider-img" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block">
        <h2>Welcome to Our University</h2>
        <p>Empowering the future through education</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/images/w2.jpg" class="d-block w-100 slider-img" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block">
        <h2>Explore Our Programs</h2>
        <p>Offering a variety of world-class degrees</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/images/w3.jpg" class="d-block w-100 slider-img" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block">
        <h2>Innovate With Us</h2>
        <p>Research, innovation, and real-world impact</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/images/w4.jpg" class="d-block w-100 slider-img" alt="Slide 4">
      <div class="carousel-caption d-none d-md-block">
        <h2>Join Our Community</h2>
        <p>Experience vibrant student life on campus</p>
      </div>
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
<!-- ====== Image Slider End ====== -->

<!-- ====== About Section Start ====== -->
<section class="py-5 about-section bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title">About Philip Kaunda College</h2>
      <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #007bff;">
    </div>

    <div class="row align-items-start">
      <!-- Left: Big Image -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="assets/images/w6.jpg" alt="About Big" class="img-fluid rounded shadow" style="height: 550px; width: 100%; object-fit: cover;">
      </div>

      <!-- Right: Small Image, Text, Button -->
      <div class="col-md-6 d-flex flex-column">
        <img src="assets/images/w7.jpg" alt="About Small" class="img-fluid rounded mb-3 align-self-start" style="max-width: 280px; height: auto;">

        <p class="text-muted">
          FROM THE DESK OF THE COLLEGE PRINCIPAL

DR. REV.PHILIP KAUNDA. PhD RS, DTh, MARS, MAPA, BTh, BMi, BPA, B Ed, Dip Th, Dip PGTM, Dip DBC.

WELCOME to Philip Kaunda College of Education & Technology hereinafter ‘PKCET’. We are an interdenomination educational college incorporated in the Republic of Zambia pursuant to the Business Names Act No. 16 of 2011 of the Laws of Zambia. Under the registration number BN 320230086237. PKCET exists solely, to provide education and support activities both at national and international level.

PKCET is a growing college whose main campus is found in Lusaka province which is also a capital city of Zambia. The college also has a branch in Botswana and looking forward to open a good number of branches outside Zambia.

        </p>

        <a href="about-us.php" class="btn btn-primary mt-auto align-self-start">Read More</a>
      </div>
    </div>
  </div>
</section>
<!-- ====== About Section End ====== -->


<!-- Space between About Us section and Cards -->
<div class="container my-5">
  <div class="row">
    <!-- School of Education Card -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <img src="assets/images/w9.jpg" class="card-img-top" alt="School of Education">
        <div class="card-body">
          <h5 class="card-title">School of Education</h5>
          <p class="card-text">Empowering future educators with the knowledge and skills to inspire the next generation of leaders and innovators in education.</p>
          <a href="departments.php" class="btn btn-primary">Read More</a>
        </div>
      </div>
    </div>

    <!-- School of Business Card -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <img src="assets/images/w10.jpg" class="card-img-top" alt="School of Business">
        <div class="card-body">
          <h5 class="card-title">School of Business</h5>
          <p class="card-text">Providing top-tier education in business management, entrepreneurship, and economics to prepare students for the global market.</p>
          <a href="departments.php" class="btn btn-primary">Read More</a>
        </div>
      </div>
    </div>

    <!-- School of Humanities Card -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <img src="assets/images/w13.jpg" class="card-img-top" alt="School of Humanities">
        <div class="card-body">
          <h5 class="card-title">School of Humanities</h5>
          <p class="card-text">Fostering critical thinking, cultural awareness, and communication skills through programs in history, literature, and philosophy.</p>
          <a href="departments.php" class="btn btn-primary">Read More</a>
        </div>
      </div>
    </div>

    <!-- School of Technology Card -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <img src="assets/images/w14.jpg" class="card-img-top" alt="School of Technology">
        <div class="card-body">
          <h5 class="card-title">School of Technology</h5>
          <p class="card-text">Equipping students with cutting-edge knowledge in computer science, engineering, and information technology to thrive in the digital age.</p>
          <a href="departments.php" class="btn btn-primary">Read More</a>
        </div>
      </div>
    </div>
  </div>
</div>


<?php include('includes/footer.php'); ?>
