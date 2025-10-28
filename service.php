<?php
$pageTitle = "Services - Jokwa Logistics";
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
    background: linear-gradient(rgba(0, 64, 125, 0.7), rgba(0, 64, 125, 0.7)), 
    url('img/carousel-2.jpg') center center / cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Our Services</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0 justify-content-center">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item"><a class="text-white" href="#">Solutions</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container py-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-uppercase mb-3" style="color: #E3272D;">Our Services</h6>
            <h1 class="mb-5" style="color:#00407D;">Reliable Logistics Solutions</h1>
        </div>
        <div class="row g-4">

            <!-- Freight Forwarding -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-1.jpg" alt="Freight Forwarding">
                    </div>
                    <h4 class="mb-3">Freight Forwarding</h4>
                    <p>We manage the smooth movement of your goods, handling every step from pick-up to delivery, across local and international borders.</p>
                    <a class="btn-slide mt-2" href="freight-forwarding"><i class="fa fa-arrow-right"></i><span> Read More</span></a>
                </div>
            </div>

            <!-- Customs Clearance -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-2.jpg" alt="Customs Clearance">
                    </div>
                    <h4 class="mb-3">Customs Clearance</h4>
                    <p>We simplify complex customs processes, ensuring your shipments clear borders quickly and comply with all regulations.</p>
                    <a class="btn-slide mt-2" href="customs-clearance"><i class="fa fa-arrow-right"></i><span> Read More</span></a>
                </div>
            </div>

            <!-- Warehousing -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-6.jpg" alt="Warehousing">
                    </div>
                    <h4 class="mb-3">Warehousing</h4>
                    <p>Secure, flexible, and scalable warehousing solutions to support your supply chain and reduce overhead costs.</p>
                    <a class="btn-slide mt-2" href="warehousing"><i class="fa fa-arrow-right"></i><span> Read More</span></a>
                </div>
            </div>

            <!-- Last-Mile Delivery -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.9s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-3.jpg" alt="Last-Mile Delivery">
                    </div>
                    <h4 class="mb-3">Last-Mile Delivery</h4>
                    <p>Timely, safe, and trackable last-mile delivery solutions that ensure your packages reach their final destination without delay.</p>
                    <a class="btn-slide mt-2" href="last-mile-delivery"><i class="fa fa-arrow-right"></i><span> Read More</span></a>
                </div>
            </div>

            <!-- Supply Chain Consultancy -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.1s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-4.jpg" alt="Supply Chain Consultancy">
                    </div>
                    <h4 class="mb-3">Supply Chain Consultancy</h4>
                    <p>We provide expert insights and strategies to optimize your logistics, cut costs, and boost operational performance.</p>
                    <a class="btn-slide mt-2" href="supply-chain-consultancy"><i class="fa fa-arrow-right"></i><span> Read More</span></a>
                </div>
            </div>

            <!-- Cargo Tracking -->
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.3s">
                <div class="service-item p-4 card-hover">
                    <div class="overflow-hidden mb-4 service-img">
                        <img class="img-fluid" src="img/service-5.jpg" alt="Cargo Tracking">
                    </div>
                    <h4 class="mb-3">Cargo Tracking</h4>
                    <p>Track your shipments in real-time with full visibility and peace of mind throughout the delivery process.</p>
                    <a class="btn-slide mt-2" href="cargo-tracking"><i class="fa fa-arrow-right"></i><span> Track Now</span></a>
                </div>
            </div>

            <!-- Products Sourcing & Procurement (highlighted) -->
            <div class="col-12 wow fadeInUp" data-wow-delay="1.5s">
                <div class="service-item p-5 card-hover" style="background: linear-gradient(135deg, #00407D, #E3272D); color:white;">
                    <h3 class="mb-3 text-white">Products Sourcing & Procurement</h3>
                    <p class="fs-5">Beyond logistics, Jokwa helps you source, negotiate, and procure high-quality products globally — ensuring value, efficiency, and reliability.</p>
                    <a class="btn btn-light mt-2" href="products-sourcing"><i class="fa fa-arrow-right"></i><span> Learn More</span></a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Service End -->

<!-- Testimonial Start -->
<?php include "includes/testimonial.php"; ?>
<!-- Testimonial End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
