<?php 
$pageTitle = "Programs Offered";
include('includes/header.php'); 
?>

<!-- Hero Section -->
<section class="programs-hero text-white text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/w23.jpg') center/cover no-repeat;">
  <div class="container">
    <h1 class="display-4 fw-bold">Programs Offered</h1>
    <p class="lead">List of available Diploma and Degree programs at our institution.</p>
  </div>
</section>

<!-- Program Tables -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row">

      <!-- Diploma Programs Table -->
      <div class="col-md-6 mb-4">
        <h3 class="text-primary mb-3">Diploma Programs</h3>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Program Name</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>Diploma in Secondary Education</td></tr>
              <tr><td>2</td><td>Diploma in Primary Education</td></tr>
              <tr><td>3</td><td>Diploma in ICT with Education</td></tr>
              <tr><td>4</td><td>Diploma in Teaching Methodology</td></tr>
              <tr><td>5</td><td>Diploma in Business Administration</td></tr>
              <tr><td>6</td><td>Diploma in Public Administration</td></tr>
              <tr><td>7</td><td>Diploma in Banking and Finance</td></tr>
              <tr><td>8</td><td>Diploma in Accountancy</td></tr>
              <tr><td>9</td><td>Diploma in Human resource</td></tr>
              <tr><td>10</td><td>Diploma in Information Communication Technology</td></tr>
              <tr><td>11</td><td>Diploma in Monitoring and evaluation</td></tr>
              <tr><td>12</td><td>Diploma in Marketing</td></tr>
              <tr><td>13</td><td>Diploma in Leadership</td></tr>
              <tr><td>14</td><td>Diploma in Procurement Mgt / Purchasing and Supply</td></tr>
              <tr><td>15</td><td>Diploma in Strategic Management</td></tr>
              <tr><td>16</td><td>Diploma in Security Management</td></tr>
              <tr><td>17</td><td>Diploma in Social Work</td></tr>
              <tr><td>18</td><td>Diploma in Theology</td></tr>
              <!-- Add more programs here -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Degree Programs Table -->
      <div class="col-md-6 mb-4">
        <h3 class="text-success mb-3">Bachelors Programs</h3>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Program Name</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>Bachelor in Secondary Education</td></tr>
              <tr><td>2</td><td>Bachelor in Primary Education</td></tr>
              <tr><td>3</td><td>Bachelor in ICT with Education</td></tr>
              <tr><td>4</td><td>Bachelor in Teaching Methodology</td></tr>
              <tr><td>5</td><td>Bachelor in Business Administration</td></tr>
              <tr><td>6</td><td>Bachelor in Public Administration</td></tr>
              <tr><td>7</td><td>Bachelor in Banking and Finance</td></tr>
              <tr><td>8</td><td>Bachelor in Accountancy</td></tr>
              <tr><td>9</td><td>Bachelor in Human resource</td></tr>
              <tr><td>10</td><td>Bachelor in Monitoring and evaluation</td></tr>
              <tr><td>11</td><td>Bachelor in Marketing</td></tr>
              <tr><td>12</td><td>Bachelor in Leadership</td></tr>
              <tr><td>13</td><td>Bachelor in Procurement Mgt / Purchasing and Supply</td></tr>
              <tr><td>14</td><td>Bachelor in Strategic Management</td></tr>
              <tr><td>15</td><td>Bachelor in Security Management</td></tr>
              <tr><td>16</td><td>Bachelor in Social Work</td></tr>
              <tr><td>17</td><td>Bachelor in Theology</td></tr>

            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- Apply Now Button -->
    <div class="text-center mt-4">
      <a href="/apply.php" class="btn btn-primary btn-lg px-5 rounded-pill">Apply Now</a>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
