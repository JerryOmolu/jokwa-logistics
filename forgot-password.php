<?php
$pageTitle = "Forgot Password - Jokwa Logistics";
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
        <h1 class="display-3 text-white mb-3 animated slideInDown">Forgot Password</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Forgot Password</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Forgot Password Form Start -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 p-4" style="border-radius: 10px;">
                <h3 class="text-center mb-4">Reset Your Password</h3>
                <p class="text-center mb-4">Enter your registered email address and we will send you instructions to reset your password.</p>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required style="border-radius: 10px; height: 50px;">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius: 10px;">Send Reset Link</button>
                </form>
                <p class="text-center mt-3 mb-0"><a href="login" style="color: #00407D;">Back to Login</a></p>
            </div>
        </div>
    </div>
</div>
<!-- Forgot Password Form End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
