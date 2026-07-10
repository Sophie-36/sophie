<?php
/*
|--------------------------------------------------------------------------
| INDEX PAGE
|--------------------------------------------------------------------------
|
| This is the homepage of the website.
| The header and footer are loaded from the includes folder.
|
*/
?>

<?php include 'includes/header.php'; ?>

<!-- ===================================================== -->
<!-- HERO SECTION                                           -->
<!-- Homepage content starts here                           -->
<!-- ===================================================== -->

<!-- ===================================================== -->
<!-- HERO SECTION WITH BACKGROUND VIDEO                    -
<!-- ===================================================== -->
<?php

if(isset($_SESSION['success'])){

    if($_SESSION['success']=="login"){

?>

<script>

document.addEventListener("DOMContentLoaded", function(){

Swal.fire({

icon:'success',

title:'Welcome!',

text:'Hi <?php echo $_SESSION["fullname"]; ?>, you have successfully logged in.',

confirmButtonColor:'#212529'

});

});

</script>

<?php

}

if($_SESSION['success']=="logout"){

?>

<script>

document.addEventListener("DOMContentLoaded", function(){

Swal.fire({

icon:'success',

title:'Goodbye!',

text:'You have successfully logged out.',

confirmButtonColor:'#212529'

});

});

</script>

<?php

}

unset($_SESSION['success']);

}

?>



<section class="hero-section">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="hero-video">

        <source src="assets/videos/furniture-hero.mp4" type="video/mp4">

        Your browser does not support HTML5 video.

    </video>

    <!-- Dark Overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero Content -->
    <div class="container">

        <div class="row min-vh-100 align-items-center">

            <div class="col-lg-7">

                <div class="hero-content" data-aos="fade-up">

                    <span class="hero-subtitle">
                        Premium Furniture Collection
                    </span>

                    <h1 class="hero-title">

                        Transform Your Living Space
                        Into Something Extraordinary

                    </h1>

                    <p class="hero-text">

                        Discover handcrafted furniture designed to bring
                        elegance, comfort and timeless beauty to every room.

                    </p>

                    <div class="hero-buttons">

                        <a href="showroom.php"
                           class="btn btn-light btn-lg">

                            Explore Collection

                        </a>

                        <a href="about.php"
                           class="btn btn-outline-light btn-lg">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">

        <span>Scroll Down</span>

        <i class="fas fa-angle-down"></i>

    </div>

</section>


<!-- ===================================================== -->
<!-- FEATURED COLLECTIONS                                  -->
<!-- Premium Furniture Showcase                            -->
<!-- ===================================================== -->

<section class="featured-products py-5">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5" data-aos="fade-up">

            <span class="section-subtitle">
                Our Collection
            </span>

            <h2 class="section-title">
                Featured Furniture
            </h2>

            <p class="section-description">

                Discover furniture pieces carefully selected
                to elevate every room in your home.

            </p>

        </div>

        <!-- Swiper Slider -->
        <div class="swiper featuredSwiper">

            <div class="swiper-wrapper">

                <!-- Product 1 -->
                <div class="swiper-slide">

                    <div class="product-card">

                        <img src="assets/images/product/product18.jpg"
                             alt="Luxury Sofa"
                             class="img-fluid">

                        <div class="product-overlay">

                            <h4>Luxury Sofa</h4>

                            <p>
                                Elegant comfort for modern living.
                            </p>

                            <a href="showroom.php"
                               class="btn btn-light">

                                View Collection

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Product 2 -->
                <div class="swiper-slide">

                    <div class="product-card">

                        <img src="assets/images/product/product2.png"
                             alt="Luxury Bed"
                             class="img-fluid">

                        <div class="product-overlay">

                            <h4>Modern Bedroom</h4>

                            <p>
                                Rest in luxury and style.
                            </p>

                            <a href="showroom.php"
                               class="btn btn-light">

                                View Collection

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Product 3 -->
                <div class="swiper-slide">

                    <div class="product-card">

                        <img src="assets/images/product/product3.png"
                             alt="Dining Set"
                             class="img-fluid">

                        <div class="product-overlay">

                            <h4>Dining Collection</h4>

                            <p>
                                Create memorable dining experiences.
                            </p>

                            <a href="showroom.php"
                               class="btn btn-light">

                                View Collection

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Product 4 -->
                <div class="swiper-slide">

                    <div class="product-card">

                        <img src="assets/images/product/product4.jpg"
                             alt="Office Chair"
                             class="img-fluid">

                        <div class="product-overlay">

                            <h4>Office Furniture</h4>

                            <p>
                                Productivity meets elegance.
                            </p>

                            <a href="showroom.php"
                               class="btn btn-light">

                                View Collection

                            </a>
							
	         </div>
				
				 </div>
					
					
						</div>
							
							
							
                <!-- Product 5 -->
                <div class="swiper-slide">

                    <div class="product-card">

                        <img src="assets/images/product/product5.jpg"
                             alt="Office Chair"
                             class="img-fluid">

                        <div class="product-overlay">

                            <h4>school Furniture</h4>

                            <p>
                                Productivity meets elegance.
                            </p>

                            <a href="showroom.php"
                               class="btn btn-light">

                                View Collection

                            </a>
							

                    </div>

                </div>
				
				</div>
						

            </div>

        </div>

    </div>

</section>




<!-- ===================================================== -->
<!-- TESTIMONIALS SECTION                                  -->
<!-- Customer Reviews & Social Proof                       -->
<!-- ===================================================== -->

<section class="testimonials-section py-5">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5" data-aos="fade-up">

            <span class="section-subtitle">
                Testimonials
            </span>

            <h2 class="section-title">
                What Our Customers Say
            </h2>

            <p class="section-description">

                Trusted by homeowners, interior designers,
                and businesses across Nigeria.

            </p>

        </div>

        <!-- Testimonial Slider -->
        <div class="swiper testimonialSwiper">

            <div class="swiper-wrapper">

                <!-- Testimonial 1 -->
                <div class="swiper-slide">

                    <div class="testimonial-card">

                        <div class="testimonial-rating">

                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>

                        </div>

                        <p class="testimonial-text">

                            The quality exceeded my expectations.
                            My living room now looks like something
                            from an interior design magazine.

                        </p>

                        <div class="testimonial-user">

                            <img src="assets/images/testimonials/product4.jpg"
                                 alt="Customer">

                            <div>

                                <h5>Sarah Johnson</h5>

                                <span>Homeowner</span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Testimonial 2 -->
                <div class="swiper-slide">

                    <div class="testimonial-card">

                        <div class="testimonial-rating">

                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>

                        </div>

                        <p class="testimonial-text">

                            Excellent customer service and fast delivery.
                            The dining set transformed our home.

                        </p>

                        <div class="testimonial-user">

                            <img src="assets/images/testimonials/product2.png"
                                 alt="Customer">

                            <div>

                                <h5>Michael Adewale</h5>

                                <span>Business Executive</span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Testimonial 3 -->
                <div class="swiper-slide">

                    <div class="testimonial-card">

                        <div class="testimonial-rating">

                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>

                        </div>

                        <p class="testimonial-text">

                            Their attention to detail is impressive.
                            Every piece feels luxurious and durable.

                        </p>

                        <div class="testimonial-user">

                            <img src="assets/images/testimonials/product1.png"
                                 alt="Customer">

                            <div>

                                <h5>Grace Williams</h5>

                                <span>Interior Designer</span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Testimonial 4 -->
                <div class="swiper-slide">

                    <div class="testimonial-card">

                        <div class="testimonial-rating">

                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>

                        </div>

                        <p class="testimonial-text">

                            The showroom experience was fantastic.
                            Highly recommended for premium furniture.

                        </p>

                        <div class="testimonial-user">

                            <img src="assets/images/testimonials/product3.png"
                                 alt="Customer">

                            <div>

                                <h5>David Thompson</h5>

                                <span>Architect</span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<?php include 'includes/footer.php'; ?>