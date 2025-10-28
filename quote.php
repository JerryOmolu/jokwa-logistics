<?php
$pageTitle = "Request A Quote - Jokwa Logistics";
?>
<?php include "includes/header.php"; ?>

    <!-- Spinner Start -->
<?php include "includes/loader.php"; ?> 
    <!-- Spinner End -->

<!-- Navbar Start -->
<?php include "includes/navbar.php"; ?>
<!-- Navbar End -->

<!-- Page Header Start -->
<div class="container-fluid page-header py-5" style="margin-bottom: 6rem; background: linear-gradient(rgba(0, 64, 125, 0.7), rgba(0, 64, 125, 0.7)), url('img/carousel-1.jpg') center center / cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3 animated slideInDown">Request A Quote</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Request A Quote</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Quote Start -->
<div class="container-xxl py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <!-- Left Info -->
            <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="text-uppercase mb-3" style="color:#E3272D;">Get A Quote</h6>
                <h1 class="mb-4" style="color:#00407D;">Request A Free Quote!</h1>
                <p class="mb-5">Fill out the form to request a free quote for our logistics services. Our team will reach out promptly to provide the best tailored solution for your shipping needs.</p>
                <div class="d-flex align-items-center">
                    <i class="fa fa-headphones fa-2x flex-shrink-0 p-3" style="border-radius: 10px; background-color:#E3272D; color:#00407D;"></i>
                    <div class="ps-4">
                        <h6>Call for any query!</h6>
                        <h3 class="m-0" style="color:#00407D;">+905313604024</h3>
                    </div>
                </div>
            </div>

            <!-- Quote Form -->
            <div class="col-lg-7">
                <div class="bg-light text-center p-5 wow fadeInUp form-card" data-wow-delay="0.3s" style="border-radius: 10px;">
                    <form action="" method="POST">
                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.2s">
                                <input type="text" name="name" class="form-control border-0" placeholder="Your Name" required style="height: 55px; border-radius: 10px;">
                            </div>
                            <!-- Email -->
                            <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                                <input type="email" name="email" class="form-control border-0" placeholder="Your Email" required style="height: 55px; border-radius: 10px;">
                            </div>
                            <!-- Mobile -->
                            <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.4s">
                                <input type="text" name="mobile" class="form-control border-0" placeholder="Your Mobile" required style="height: 55px; border-radius: 10px;">
                            </div>
                            <!-- Service -->
                            <div class="col-12 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                                <select name="service" class="form-select border-0" style="height: 55px; border-radius: 10px;" required>
                                    <option selected disabled>Select A Service</option>
                                    <option value="Freight Forwarding">Freight Forwarding</option>
                                    <option value="Customs Clearance">Customs Clearance</option>
                                    <option value="Warehousing">Warehousing</option>
                                    <option value="Last-Mile Delivery">Last-Mile Delivery</option>
                                    <option value="Supply Chain Consultancy">Supply Chain Consultancy</option>
                                    <option value="Cargo Tracking">Cargo Tracking</option>
                                    <option value="Product Sourcing & Procurement">Product Sourcing & Procurement</option>
                                </select>
                            </div>
                            <!-- Note -->
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.6s">
                                <textarea name="note" class="form-control border-0" placeholder="Special Note" style="border-radius: 10px; height: 100px;"></textarea>
                            </div>
                            <!-- Submit -->
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.7s">
                                <button class="btn w-100 py-3" type="submit" style="border-radius: 10px; background:#00407D; color:white;">
                                    Submit Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Quote End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
