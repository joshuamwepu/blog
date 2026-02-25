<?php 
$pageTitle = "Contact Us";
include('includes/header.php'); 
?>

<!-- Hero Banner -->
<section class="contact-hero text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/w22.jpg') center/cover no-repeat;">
  <div class="container">
    <h1 class="display-4 fw-bold">Get in Touch</h1>
    <p class="lead">We’re here to answer your questions and support your journey.</p>
  </div>
</section>

<!-- Contact Info Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4 text-center">

      <!-- Address -->
      <div class="col-md-4">
        <div class="p-4 border rounded bg-white shadow-sm h-100">
          <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
          <h5 class="mb-2">Our Address</h5>
          <p>Philip Kaunda Collage of Education & Technology<br> P.O.BOX 36439, Lusaka, Zambia</p>
        </div>
      </div>

      <!-- Phone -->
      <div class="col-md-4">
        <div class="p-4 border rounded bg-white shadow-sm h-100">
          <i class="fas fa-phone-alt fa-3x text-success mb-3"></i>
          <h5 class="mb-2">Call Us</h5>
          <p>+260 979685634<br>+260 966685634</p>
        </div>
      </div>

      <!-- Email -->
      <div class="col-md-4">
        <div class="p-4 border rounded bg-white shadow-sm h-100">
          <i class="fas fa-envelope fa-3x text-danger mb-3"></i>
          <h5 class="mb-2">Email Us</h5>
          <p>chaplainpkaunda@gmail.com <br>philipkaundacollege87@gmail.com</p>
        </div>
      </div>

    </div>

    <!-- Location Map Section -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-4">
      <h3 class="fw-bold">Find Us at Findeco House, Lusaka</h3>
      <p class="text-muted">You can locate our offices at the iconic Findeco House in the heart of Lusaka.</p>
    </div>
    <div class="ratio ratio-16x9 shadow rounded">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.690259592127!2d28.282050774084005!3d-15.406759885158955!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19408c3b9f5567f7%3A0x8f92e8c0dd53a6eb!2sFindeco%20House!5e0!3m2!1sen!2szm!4v1714471490784!5m2!1sen!2szm" 
        width="600" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>


    <!-- Social Icons -->
    <div class="text-center mt-5">
      <h5 class="mb-3">Follow Us</h5>
      <div class="d-flex justify-content-center gap-4 fs-4">
        <a href="https://www.facebook.com/profile.php?id=61561713644208" class="text-primary"><i class="fab fa-facebook"></i></a>
        <a href="#" class="text-info"><i class="fab fa-twitter"></i></a>
        <a href="#" class="text-danger"><i class="fab fa-instagram"></i></a>
        <a href="#" class="text-primary"><i class="fab fa-linkedin"></i></a>
        <a href="#" class="text-success"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="text-secondary"><i class="fab fa-telegram"></i></a>
      </div>
    </div>

  </div>
</section>

<?php include('includes/footer.php'); ?>
