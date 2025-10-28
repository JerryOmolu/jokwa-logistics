<?php
$pageTitle = "Contact Us - Jokwa Logistics";
?>
<?php include "includes/header.php"; ?>

    <!-- Spinner Start -->
<?php include "includes/loader.php"; ?> 
    <!-- Spinner End -->


<!-- Navbar Start -->
<?php include "includes/navbar.php"; ?>
<!-- Navbar End -->

<!-- Page Header Start -->
<div class="container-fluid page-header py-5" style="margin-bottom: 6rem; background: linear-gradient(rgba(0, 64, 125, 0.7), rgba(0, 64, 125, 0.7)), url('img/carousel-2.jpg') center center / cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Contact Us</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Contact Info Start -->
<div class="container py-5">
    <div class="row g-4 text-center">
        <!-- Turkey HQ -->
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
            <div class="bg-light p-4 rounded shadow-sm contact-card">
                <i class="fa fa-map-marker-alt fa-2x mb-3" style="color:#E3272D;"></i>
                <h5 class="mb-2 fw-bold" style="color:#0046AA;">Corporate Headquarters (Turkey)</h5>
                <p class="mb-0">Hayriye Tüccari Cad.Katip Kasım Mahallesi Katip Kasım Camii Sokak Emin İş Merkezi 2 No:16 Kat:1 Laleli / IST.</p>
            </div>
        </div>

        <!-- Nigeria Office -->
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="bg-light p-4 rounded shadow-sm contact-card">
                <i class="fa fa-map-marker-alt fa-2x mb-3" style="color:#E3272D;"></i>
                <h5 class="mb-2 fw-bold" style="color:#0046AA;">Nigeria Office</h5>
                <p class="mb-0">58b Awoniyi Elemo, by Rollace Hotel, Ajao Estate, Lagos.</p>
            </div>
        </div>

        <!-- Email & Phone -->
        <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
            <div class="bg-light p-4 rounded shadow-sm contact-card">
                <i class="fa fa-envelope fa-2x mb-3" style="color:#E3272D;"></i>
                <h5 class="mb-2 fw-bold" style="color:#0046AA;">Email & Phone</h5>
                <p class="mb-0">info@jokwalogistics.com</p>
                <p class="mb-0 mt-2">+90 555 123 4567 (Turkey)</p>
                <p class="mb-0">+234 803 660 3535 (Nigeria)</p>
            </div>
        </div>
    </div>
</div>
<!-- Contact Info End -->

<!-- Contact Start -->
<div class="container-fluid overflow-hidden py-5 px-lg-0">
    <div class="container contact-page py-5 px-lg-0">
        <div class="row g-5 mx-lg-0">
            <!-- Contact Form -->
            <div class="col-md-6 contact-form wow fadeIn" data-wow-delay="0.1s">
                <h6 class="text-uppercase" style="color:#E3272D;">Get In Touch</h6>
                <h1 class="mb-4" style="color:#0046AA;">We Would Love To Hear From You</h1>
                <div class="bg-light p-4 rounded">
    <form action="process-form.php" method="POST" class="p-4 bg-light rounded shadow-sm">
    <div class="row g-3">
        <!-- Name -->
        <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.6s">
            <input type="text" name="name" class="form-control form-control-lg border-primary" placeholder="Your Name" required>
        </div>

        <!-- Email -->
        <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
            <input type="email" name="email" class="form-control form-control-lg border-primary" placeholder="Your Email" required>
        </div>

        <!-- Mobile -->
        <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.8s">
            <input type="text" name="mobile" class="form-control form-control-lg border-primary" placeholder="Your Mobile" required>
        </div>

        <!-- Service Option -->
        <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.9s">
            <select name="service" class="form-select form-select-lg border-primary" required>
                <option selected disabled>Select a Service</option>
                <option value="Freight Forwarding">Freight Forwarding</option>
                <option value="Customs Clearance">Customs Clearance</option>
                <option value="Warehousing">Warehousing</option>
                <option value="Last-Mile Delivery">Last-Mile Delivery</option>
                <option value="Supply Chain Consultancy">Supply Chain Consultancy</option>
                <option value="Products Sourcing and Procurement">Products Sourcing and Procurement</option>
            </select>
        </div>

        <!-- Special Note -->
        <div class="col-12 wow fadeInUp" data-wow-delay="1.0s">
            <textarea name="message" class="form-control border-primary" placeholder="Special Note" rows="4"></textarea>
        </div>

        <!-- Submit Button -->
        <div class="col-12 wow fadeInUp" data-wow-delay="1.1s">
            <button class="btn w-100 py-3" type="submit" style="background-color:#0046AA; color:#fff; font-weight:600;">
                Submit Request
            </button>
        </div>
    </div>
</form>

                </div>
            </div>

            <!-- Map -->
            <div class="col-md-6 pe-lg-0 wow fadeInRight" data-wow-delay="0.2s">
                <div class="position-relative h-100 rounded shadow-sm" style="overflow: hidden; border:4px solid #0046AA;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d2531.814179480044!2d28.95350141011134!3d41.00662479233902!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sHayriye%20T%C3%BCccari%20Cad.Katip%20Kas%C4%B1m%20Mahallesi%20Katip%20Kas%C4%B1m%20Camii%20Sokak%20Emin%20%C4%B0%C5%9F%20Merkezi%202%20No%3A16%20Kat%3A1%20Laleli%20%2F%20IST.!5e0!3m2!1sen!2sus!4v1751898612944!5m2!1sen!2sus"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
