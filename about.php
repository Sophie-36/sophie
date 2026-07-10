<?php
/*
|--------------------------------------------------------------------------
| ABOUT US PAGE
|--------------------------------------------------------------------------
|
| This page introduces visitors to the company,
| its history, mission and vision.
|
*/

include 'includes/header.php';
?>

<!-- ===================================================== -->
<!-- ABOUT HERO SECTION                                    -->
<!-- Large Banner with Background Image                     -->
<!-- ===================================================== -->

<section class="about-hero">

    <!-- Dark Overlay -->
    <div class="overlay"></div>

    <div class="container">

        <div class="row justify-content-center align-items-center text-center vh-100">

            <div class="col-lg-8">

                <div class="hero-content">

                    <h1 class="display-3 fw-bold">

                        About FurnitureHub

                    </h1>

                    <p class="lead mt-3">

                        Crafting premium furniture that transforms
                        houses into beautiful homes.

                    </p>

                    <!-- Breadcrumb Navigation -->

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb justify-content-center">

                            <li class="breadcrumb-item">

                                <a href="index.php">

                                    Home

                                </a>

                            </li>

                            <li class="breadcrumb-item active">

                                About Us

                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<!-- OUR STORY                                             -->
<!-- Two Column Bootstrap Layout                           -->
<!-- ===================================================== -->

<section class="py-5">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- Story Image -->

            <div class="col-lg-6">

                <img src="assets/images/product/product15.jpg"
                     class="img-fluid rounded shadow-lg"
                     alt="Our Story">

            </div>

            <!-- Story Content -->

            <div class="col-lg-6">

                <span class="section-subtitle">

                    OUR STORY

                </span>

                <h2 class="section-title my-3">

                    Furniture Designed For Modern Living

                </h2>

                <p>

                    FurnitureHub was founded with one mission:
                    to create elegant furniture that combines
                    beauty, comfort and durability.

                </p>

                <p>

                    Every furniture piece is carefully selected
                    from trusted manufacturers to ensure premium
                    quality and timeless design.

                </p>

                <p>

                    We proudly furnish homes, offices,
                    hotels and commercial spaces with
                    exceptional furniture collections.

                </p>

                <a href="showroom.php"
                   class="btn btn-dark btn-lg mt-3">

                    Visit Our Showroom

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ===================================================== -->
<!-- MISSION • VISION • VALUES                             -->
<!-- Bootstrap Cards                                       -->
<!-- ===================================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-subtitle">

                WHO WE ARE

            </span>

            <h2 class="section-title">

                Our Foundation

            </h2>

        </div>

        <div class="row g-4">

            <!-- Mission -->

            <div class="col-lg-4">

                <div class="info-card">

                    <i class="fas fa-bullseye"></i>

                    <h4>Our Mission</h4>

                    <p>

                        To provide elegant, affordable
                        and durable furniture that
                        enhances every living space.

                    </p>

                </div>

            </div>

            <!-- Vision -->

            <div class="col-lg-4">

                <div class="info-card">

                    <i class="fas fa-eye"></i>

                    <h4>Our Vision</h4>

                    <p>

                        To become Nigeria's most
                        trusted furniture destination
                        for homes and businesses.

                    </p>

                </div>

            </div>

            <!-- Values -->

            <div class="col-lg-4">

                <div class="info-card">

                    <i class="fas fa-gem"></i>

                    <h4>Core Values</h4>

                    <p>

                        Integrity, Quality,
                        Innovation and
                        Customer Satisfaction.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<?php include 'includes/footer.php'; ?>