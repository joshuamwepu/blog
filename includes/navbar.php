<style>
  /* General body overflow fix */
  body {
    overflow-x: hidden;
    margin: 0;
    padding: 0;
  }

  /* Navbar styling */
  .navbar {
    background-color: #002147; /* Deep university blue */
    position: relative;
    z-index: 1000;
  }

  .navbar-brand img {
    height: 50px;
    max-height: 50px;
    object-fit: contain;
  }

  .nav-link {
    color: #fff !important;
    font-weight: 500;
    transition: 0.3s ease;
  }

  .nav-link:hover {
    color: #ffd700 !important; /* Gold */
  }

  .navbar-toggler {
    border-color: #ffffff;
  }

  .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
  }

  /* Prevent scroll from dropdowns overflowing on small screens */
  @media (max-height: 600px) {
    .navbar-collapse {
      max-height: 80vh;
      overflow-y: auto;
    }
  }

  html, body {
    max-width: 100%;
    overflow-x: hidden;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="assets/images/v1.jpg" alt="University Logo"> <!-- Replace with your logo -->
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="home"><i class="fas fa-home"></i> Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-graduation-cap"></i> Programs
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="programs-list">Bachelor/Diplomas</a></li>
            <li><a class="dropdown-item" href="certificates">Certificates</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="apply"><i class="fas fa-pencil-alt"></i> Apply Now</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="academic"><i class="fas fa-pencil-alt"></i>Academic</a>
        </li>
        
        
        <li class="nav-item">
          <a class="nav-link" href="departments"><i class="fas fa-building"></i> Departments</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="about-us"><i class="fas fa-info-circle"></i> About Us</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact-us"><i class="fas fa-envelope"></i> Contact</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="school"><i class="fas fa-user"></i>Student/Staff Login</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="https://lms.philipkaundacollege.edu.zm"><i class="fas fa-user"></i>eLearning</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
