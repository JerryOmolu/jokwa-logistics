<?php
$pageTitle = "Login - Jokwa Logistics";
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
        <h1 class="display-3 text-white mb-3 animated slideInDown">Login</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Login</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Login Form Start -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 p-4" style="border-radius: 10px;">
                <h3 class="text-center mb-4">Welcome Back</h3>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required style="border-radius: 10px; height: 50px;">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required style="border-radius: 10px; height: 50px;">
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember Me</label>
                        </div>
                        <div>
                            <a href="forgot-password" style="color: #00407D;">Forgot Password?</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3" style="border-radius: 10px;">Login</button>
                </form>
                <p class="text-center mt-3 mb-0">Don't have an account? <a href="register" style="color: #00407D;">Register Here</a></p>
            </div>
        </div>
    </div>
</div>
<!-- Login Form End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
