<?php
$pageTitle = "Pricing - Jokwa Logistics";
?>
<?php include "includes/header.php"; ?>

    <!-- Spinner Start -->
<?php include "includes/loader.php"; ?> 
    <!-- Spinner End -->

<!-- Navbar Start -->
<?php include "includes/navbar.php"; ?>    
<!-- Navbar End -->

<!-- Page Header Start -->
<div class="container-fluid page-header py-5" style="margin-bottom: 6rem; 
    background: linear-gradient(rgba(0, 70, 170, 0.8), rgba(227, 39, 45, 0.8)), 
    url('img/carousel-3.jpg') center center / cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Pricing</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Pricing</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Pricing Start -->
<div class="container-xxl py-5">
    <div class="container py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-uppercase" style="color:#00407D;">Our Pricing Plans</h6>
            <h1 class="mb-5">Flexible Logistics Solutions</h1>
        </div>
        <div class="row g-4">

            <!-- Basic Plan -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="price-item border p-4 text-center shadow-sm" style="border-radius: 10px;">
                    <h5 class="mb-3" style="color:#00407D;">Basic Plan</h5>
                    <h1 class="display-5 mb-4">
                        $<span class="count-price" data-target="49">0</span>
                        <small class="fs-6">/ Shipment</small>
                    </h1>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Local Freight Only</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Basic Tracking</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Customer Support</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>3 Days Delivery</li>
                    </ul>
                    <a class="btn btn-primary rounded-pill px-4" href="#">Order Now</a>
                </div>
            </div>

            <!-- Standard Plan -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="price-item border p-4 text-center shadow-sm" style="border-radius: 10px;">
                    <h5 class="mb-3" style="color:#00407D;">Standard Plan</h5>
                    <h1 class="display-5 mb-4">
                        $<span class="count-price" data-target="99">0</span>
                        <small class="fs-6">/ Shipment</small>
                    </h1>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>National Freight</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Advanced Tracking</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Priority Support</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>2 Days Delivery</li>
                    </ul>
                    <a class="btn btn-primary rounded-pill px-4" href="#">Order Now</a>
                </div>
            </div>

            <!-- Premium Plan -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.7s">
                <div class="price-item border p-4 text-center shadow-sm" style="border-radius: 10px;">
                    <h5 class="mb-3" style="color:#00407D;">Premium Plan</h5>
                    <h1 class="display-5 mb-4">
                        $<span class="count-price" data-target="149">0</span>
                        <small class="fs-6">/ Shipment</small>
                    </h1>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>International Freight</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Real-Time Tracking</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Dedicated Support</li>
                        <li class="mb-3"><i class="fa fa-check text-success me-2"></i>Same-Day Processing</li>
                    </ul>
                    <a class="btn btn-primary rounded-pill px-4" href="#">Order Now</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Pricing End -->


<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
