<?php
/*
|--------------------------------------------------------------------------
| CONTACT US PAGE
|--------------------------------------------------------------------------
|
| This page allows customers to contact FurnitureHub.
| Later, the form will submit using PHP + AJAX.
|
*/

include 'includes/header.php';
?>

<!-- ====================================================== -->
<!-- CONTACT HERO SECTION                                   -->
<!-- ====================================================== -->

<section class="contact-hero">

    <div class="overlay">
	
     <div class="container">

        <div class="row justify-content-center text-center align-items-center">

            <div class="col-lg-8">

                <div class="hero-content">

                    <h1 class="display-3 fw-bold">
                        Contact Us
                    </h1>

                    <p class="lead">
                        We'd love to hear from you. Reach out today and let's
                        help you furnish your dream home.
                    </p>

                    <!-- Breadcrumb -->

                    <nav>

                        <ol class="breadcrumb justify-content-center">

                            <li class="breadcrumb-item">

                                <a href="index.php">

                                    Home

                                </a>

                            </li>

                            <li>

                                Contact Us

                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </div>
    </div>
  
</section>
<!-- ====================================================== -->
<!-- CONTACT INFORMATION                                    -->
<!-- ====================================================== -->

<section class="py-5">

<div class="container">

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="contact-card">

<i class="fas fa-map-marker-alt"></i>

<h4>Our Office</h4>

<p>

suite 7,kamal plaza,bodija-sectariat road,<br>

Ibadan,<br>

Oyo State, Nigeria

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="contact-card">

<i class="fas fa-phone"></i>

<h4>Call Us</h4>

<p>

+234 916 204 5547

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="contact-card">

<i class="fas fa-envelope"></i>

<h4>Email</h4>

<p>

info@furniturehub.com

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="contact-card">

<i class="fas fa-clock"></i>

<h4>Working Hours</h4>

<p>

Monday - sunday

8:00AM - 6:00PM

ALWAYS AVAILABLE 24/7 

</p>

</div>

</div>

</div>

</div>

</section>


<!-- ====================================================== -->
<!-- CONTACT FORM                                           -->
<!-- ====================================================== -->

<section class="pb-5">

<div class="container">

<div class="row g-5">

<!-- Contact Form -->

<div class="col-lg-7">

<div class="contact-form">

<h2 class="mb-4">

Send Us A Message

</h2>

<form>

<div class="row">

<div class="col-md-6 mb-3">

<input
type="text"
class="form-control"
placeholder="Full Name">

</div>

<div class="col-md-6 mb-3">

<input
type="email"
class="form-control"
placeholder="Email Address">

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<input
type="text"
class="form-control"
placeholder="Phone Number">

</div>

<div class="col-md-6 mb-3">

<input
type="text"
class="form-control"
placeholder="Subject">

</div>

</div>

<div class="mb-3">

<textarea
rows="7"
class="form-control"
placeholder="Type your message..."></textarea>

</div>

<button class="btn btn-dark btn-lg">

<i class="fas fa-paper-plane me-2"></i>

Send Message

</button>

</form>

</div>

</div>

<!-- Company Info -->

<div class="col-lg-5">

<div class="company-box">

<h2>

Why Contact FurnitureHub?

</h2>

<p>

Need help selecting furniture?

Looking for custom interior solutions?

Our experts are always available.

</p>

<ul class="list-unstyled">

<li>

✔ Free Consultation

</li>

<li>

✔ Fast Delivery

</li>

<li>

✔ Installation Services

</li>

<li>

✔ Quality Guarantee

</li>

</ul>

<hr>

<h5>

Follow Us

</h5>

<div class="social-icons">

<a href="#"><i class="fab fa-facebook-f"></i></a>

<a href="#"><i class="fab fa-instagram"></i></a>

<a href="#"><i class="fab fa-twitter"></i></a>

<a href="#"><i class="fab fa-linkedin-in"></i></a>

</div>

</div>

</div>

</div>

</div>

</section>


<!-- ====================================================== -->
<!-- GOOGLE MAP                                             -->
<!-- ====================================================== -->

<section>

<iframe

src="https://www.google.com/maps?q=Ibadan&output=embed"

width="100%"

height="450"

style="border:0;"

loading="lazy">

</iframe>

</section>


<!-- ====================================================== -->
<!-- FAQ                                                    -->
<!-- ====================================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2>

Frequently Asked Questions

</h2>

</div>

<div class="accordion" id="faqAccordion">

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button"
data-bs-toggle="collapse"
data-bs-target="#faq1">

Do you deliver nationwide?

</button>

</h2>

<div id="faq1"
class="accordion-collapse collapse show"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Yes. We deliver across Nigeria.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
data-bs-toggle="collapse"
data-bs-target="#faq2">

Can I customize furniture?

</button>

</h2>

<div id="faq2"
class="accordion-collapse collapse"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Absolutely. We produce custom furniture.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
data-bs-toggle="collapse"
data-bs-target="#faq3">

How long is delivery?

</button>

</h2>

<div id="faq3"
class="accordion-collapse collapse"
data-bs-parent="#faqAccordion">

<div class="accordion-body">

Usually between 3–7 working days.

</div>

</div>

</div>

</div>

</div>

</section>


<!-- ====================================================== -->
<!-- CALL TO ACTION                                         -->
<!-- ====================================================== -->

<section class="cta-section py-5">

<div class="container text-center">

<h2>

Ready To Transform Your Space?

</h2>

<p>

Visit our showroom or contact our design experts today.

</p>

<a href="showroom.php"
class="btn btn-warning btn-lg">

Browse Furniture

</a>

</div>

</section>



<?php include 'includes/footer.php'; ?>