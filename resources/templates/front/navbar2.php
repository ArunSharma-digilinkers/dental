<nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-2">
  <div class="container d-flex justify-content-between align-items-center">

    <!-- LEFT: Logo -->
    <a class="navbar-brand" href="<?php echo $path; ?>">
      <img src="<?php echo $path; ?>img/logo-white.png" alt="Logo" class="img-fluid logo-width">
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar"
      aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- CENTER: Menu Items -->
    <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
      <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Home
        </a>
        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
          <li><a class="dropdown-item text-uppercase dropdown-style" href="<?php echo $path; ?>index">Home 1</a></li>
          <li><a class="dropdown-item text-uppercase dropdown-style" href="<?php echo $path; ?>index-1">Home 2</a></li>
          <li><a class="dropdown-item text-uppercase dropdown-style" href="<?php echo $path; ?>">Home 3</a></li>
        </ul>
      </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="<?php echo $path; ?>about-us">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="<?php echo $path; ?>services">Services</a>
        </li>
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-uppercase" href="#" id="navbarDropdown" role="button"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            our services
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="cosmetic-boxes">Cosmetic Boxes</a>
            <a class="dropdown-item" href="customized-gift-box">Customized Gift Boxes</a>
            <a class="dropdown-item" href="fashion-accessories">Fashion Accessories</a>
          </div>
        </li> -->
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="<?php echo $path; ?>contact-us">Contact</a>
        </li>
      </ul>
    </div>

    <!-- RIGHT: Social Icons -->
    <div class="d-none d-lg-flex align-items-center">
      <a href="#" class="text-white mx-2" aria-label="Instagram"><i class="fab fa-instagram fa-lg"></i></a>
      <a href="#" class="text-white mx-2" aria-label="Facebook"><i class="fab fa-facebook-f fa-lg"></i></a>
      <a href="#" class="text-white mx-2" aria-label="YouTube"><i class="fab fa-youtube fa-lg"></i></a>
      <a href="#" class="text-white mx-2" aria-label="Twitter"><i class="fab fa-twitter fa-lg"></i></a>
    </div>

  </div>
</nav>
