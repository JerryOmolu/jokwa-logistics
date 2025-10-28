<?php
$pageTitle = "Register - Jokwa Logistics";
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
        <h1 class="display-3 text-white mb-3">Register</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="index">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Register</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Register Form Start -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="bg-light p-5 rounded shadow">
                <h4 class="mb-4 text-center">Create Your Account</h4>
                <form action="#" method="POST">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" name="fullName" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius: 10px;">Register</button>
                </form>
                <p class="mt-3 text-center">Already have an account? <a href="login" style="color: #00407D;">Login Here</a></p>
            </div>
        </div>
    </div>
</div>
<!-- Register Form End -->

<!-- Footer Start -->
<?php include "includes/footer.php"; ?>
