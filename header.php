<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
/*
|--------------------------------------------------------------------------
| HEADER FILE
|--------------------------------------------------------------------------
|
| This file contains:
| 1. HTML document setup
| 2. CSS libraries
| 3. Website navigation
| 4. Top announcement bar
|
| Every page will include this file using:
|
| include 'includes/header.php';
|
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Character Encoding -->
    <meta charset="UTF-8">

    <!-- Makes website responsive on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page Title -->
    <title>FurnitureHub - Premium Furniture Store</title>

    <!-- ===================================================== -->
    <!-- BOOTSTRAP CSS                                          -->
    <!-- Bootstrap helps us build responsive layouts faster     -->
    <!-- ===================================================== -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ===================================================== -->
    <!-- FONT AWESOME                                           -->
    <!-- Provides modern icons                                  -->
    <!-- ===================================================== -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- ===================================================== -->
    <!-- GOOGLE FONTS                                           -->
    <!-- Playfair Display = Elegant headings                    -->
    <!-- Poppins = Clean body text                              -->
    <!-- ===================================================== -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- ===================================================== -->
    <!-- SWIPER CSS                                             -->
    <!-- Used later for sliders and carousels                   -->
    <!-- ===================================================== -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- ===================================================== -->
    <!-- AOS (Animate On Scroll)                                -->
    <!-- Used for fade-in and scroll animations                 -->
    <!-- ===================================================== -->
    <link rel="stylesheet"
        href="https://unpkg.com/aos@next/dist/aos.css">

    <!-- ===================================================== -->
    <!-- CUSTOM CSS                                             -->
    <!-- Our own stylesheet                                     -->
    <!-- ===================================================== -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- ===================================================== -->
    <!-- TOP ANNOUNCEMENT BAR                                   -->
    <!-- Displays important store information                   -->
    <!-- ===================================================== -->
    <div class="top-bar text-center py-2" style="background-color:black; color: white">

        <small>
            🚚 Free Delivery on Orders Above ₦500,000
        </small>

    </div>

    <!-- ===================================================== -->
    <!-- MAIN NAVIGATION BAR                                    -->
    <!-- Sticky navigation remains visible while scrolling      -->
    <!-- ===================================================== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">

    <div class="container">

        <!-- ============================================= -->
        <!-- WEBSITE LOGO                                 -->
        <!-- ============================================= -->
        <a class="navbar-brand me-4" href="index.php">

            <img src="./assets/images/furniture-logo.png"
                 alt="FurnitureHub Logo"
                 class="site-logo" width="200px"  height="70px">

        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Navigation -->
        <div class="collapse navbar-collapse align-items-center"
             id="mainNavbar">

            <ul class="navbar-nav mx-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="showroom.php">Showroom</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#"
                       data-bs-toggle="dropdown">
                        Categories
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Sofas</a></li>
                        <li><a class="dropdown-item" href="#">Beds</a></li>
                        <li><a class="dropdown-item" href="#">Dining Sets</a></li>
                        <li><a class="dropdown-item" href="#">Office Furniture</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

            </ul>

            <!-- Icons -->
            <div class="nav-icons d-flex align-items-center gap-4">

                <a href="#" class="text-dark">
                    <i class="fas fa-search"></i>
					
					
					
                </a>

                <a href="#" class="text-dark position-relative">
                    <i class="fas fa-heart"></i>
                    <span class="badge bg-danger rounded-pill cart-badge">0</span>
                </a>

                <a href="#" class="text-dark position-relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-dark rounded-pill cart-badge">0</span>
                </a>

                
			<?php if(isset($_SESSION['user_id'])) { ?>

<li class="nav-item dropdown">

    <a class="nav-link dropdown-toggle"
       href="#"
       data-bs-toggle="dropdown">

        <i class="fas fa-user"></i>

        <?php echo $_SESSION['fullname']; ?>

    </a>

    <ul class="dropdown-menu">

        <li>
            <a class="dropdown-item" href="profile.php">
                My Profile
            </a>
        </li>

        <li>
            <a class="dropdown-item text-danger" href="logout.php">
                Logout
            </a>
        </li>

    </ul>

</li>

<?php } else { ?>

<li class="nav-item dropdown">

    <a class="nav-link dropdown-toggle"
       href="#"
       data-bs-toggle="dropdown">

        <i class="fas fa-user"></i>

       

    </a>

    <ul class="dropdown-menu">

        <li>
            <a class="dropdown-item" href="login.php">
                Login
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="register.php">
                Register
            </a>
        </li>

    </ul>

</li>

<?php } ?>

            </div>

        </div>

    </div>

</nav>
    <!-- ===================================================== -->
    <!-- PAGE CONTENT STARTS HERE                               -->
    <!-- Each page content will appear below the navbar         -->
    <!-- ===================================================== -->