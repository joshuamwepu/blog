<?php 
$pageTiltle = "Departments";
include('includes/header.php'); 
?>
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
<!-- Departments Section -->
<section class="departments-section py-5">
  <div class="container">
    <h2 class="text-center mb-5">Our Departments</h2>
    
    <div class="row">
      <!-- School of Education -->
      <!-- School of Education -->
<div class="col-md-3 mb-4">
  <div class="card shadow-sm">
    <img src="assets/images/w10.jpg" class="card-img-top" alt="School of Education"> 
    <div class="card-body">
      <h5 class="card-title text-center">School of Education</h5>
      <p class="card-text">
        The School of Education is committed to providing high-quality education programs that foster the development of educators. Our programs are designed to equip future teachers with the necessary skills and knowledge to excel in their profession.
      </p>
      <p class="card-text">
        We offer Degree and Diploma programs in various fields of education, ensuring that our graduates are well-prepared to meet the demands of the ever-evolving educational landscape.
      </p>
    </div>
  </div>
</div>

<!-- School of Business -->
<div class="col-md-3 mb-4">
  <div class="card shadow-sm">
    <img src="assets/images/w15.jpg" class="card-img-top" alt="School of Business"> 
    <div class="card-body">
      <h5 class="card-title text-center">School of Business</h5>
      <p class="card-text">
        The School of Business is dedicated to providing students with a comprehensive understanding of the business world. Our curriculum is designed to prepare students for leadership roles in a wide range of industries.
      </p>
      <p class="card-text">
        Offering Degree and Diploma programs in Business Administration, Accounting, and Marketing, the School of Business equips students with the skills to excel in today's competitive business environment.
      </p>
    </div>
  </div>
</div>

<!-- School of Humanities -->
<div class="col-md-3 mb-4">
  <div class="card shadow-sm">
    <img src="assets/images/w12.jpg" class="card-img-top" alt="School of Humanities">
    <div class="card-body">
      <h5 class="card-title text-center">School of Humanities</h5>
      <p class="card-text">
        The School of Humanities offers programs that explore human culture, history, and society. Through the study of literature, philosophy, and the arts, students develop critical thinking and communication skills.
      </p>
      <p class="card-text">
        All programs in the School of Humanities are offered at Certificate and Diploma levels.
      </p>
    </div>
  </div>
</div>

<!-- School of Technology -->
<div class="col-md-3 mb-4">
  <div class="card shadow-sm">
    <img src="assets/images/w14.jpg" class="card-img-top" alt="School of Technology">
    <div class="card-body">
      <h5 class="card-title text-center">School of Technology</h5>
      <p class="card-text">
        The School of Technology provides practical and hands-on training to prepare students for careers in the tech industry. Programs cover areas such as software development, networking, and IT support.
      </p>
      <p class="card-text">
        All programs are offered at Certificate and Diploma levels, structured into Level 1, Level 2, and Level 3 qualifications to build progressive skills and knowledge.
      </p>
    </div>
  </div>
</div>


    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
