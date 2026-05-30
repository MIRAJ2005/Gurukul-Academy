<!<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gurukul Academy</title>
    <!-- Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="css/HomePage.css">
    <script src="js/script.js"></script>
</head>

<body>
    
    <!-- Navbar -->
    <nav class="navbar sticky-top navbar-expand-xl">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="images/LOGO.png" class="logo d-inline-block align-text-top">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                        <a class="nav-link" href="HomePage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="CoursePage.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="AdmissionPage.php">Admission</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="GalleryPage.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ResultsPage.php">Results</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="AboutPage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ContactPage.php">Contact Us</a>
                    </li>
                </ul>
                <div class="logregister">
                    <a class="btn logsin btn-secondary" href="user/login.php"> <i class="bi bi-box-arrow-in-right"></i>  Student Login</a>
                    <a class="btn logsin btn-secondary" href="admin/login.php"> <i class="bi bi-person-plus-fill"></i>  Admin Login</a>
                </div>
            </div>
        </div>
    </nav>
    <header class="bg-primary text-white text-center py-4">
        <h1 class="display-12 fw-bold">Results</h1>
    </header>

    <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-6">
        <img src="images/r1.jpg" class="img-fluid rounded shadow-sm" alt="Event 1">
      </div>
      <div class="col-md-6">
        <img src="images/r3.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
      <div class="col-md-6">
        <img src="images/r4.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
      <div class="col-md-6">
        <img src="images/r6.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
      <div class="col-md-6">
        <img src="images/r7.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
      <div class="col-md-6">
        <img src="images/r2.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
      <div class="col-md-12">
        <img src="images/r8.jpg" class="img-fluid rounded  shadow-sm" alt="Event 2">
      </div>
</div>
</div>


















<!-- Footer  -->
<div class="container">
    <footer class="row py-5">
        <div class="col-md-3 mb-4">
            <a href="#"><img src="images/LOGO.png" alt="Logo" class="img-fluid" style="max-height: 100px;"></a>
        </div>
        <div class="col-md-1 mb-3"></div>
        <div class="col-md-2 mb-3">
            <h5>About Us</h5>
            <ul class="nav flex-column">
                 <li class="nav-item mb-2"><a href="HomePage.php" class="nav-link p-0 text-body-secondary">Home</a></li>
                    <li class="nav-item mb-2"><a href="AboutPage.php" class="nav-link p-0 text-body-secondary">About Us</a></li>
                    <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">News and Updates</a></li>
                    <li class="nav-item mb-2"><a href="GalleryPage.php" class="nav-link p-0 text-body-secondary">Gallery</a></li>
                    <li class="nav-item mb-2"><a href="GalleryPage.php" class="nav-link p-0 text-body-secondary">Blogs</a></li>
            </ul>
        </div>
        <div class="col-md-2 mb-3">
            <h5>Important Links</h5>
            <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">Notifications</a></li>
                    <li class="nav-item mb-2"><a href="CoursePage.php" class="nav-link p-0 text-body-secondary">Courses</a></li>
                    <li class="nav-item mb-2"><a href="AdmissionPage.php" class="nav-link p-0 text-body-secondary">Admissions</a></li>
                    <li class="nav-item mb-2"><a href="ContactPage.php" class="nav-link p-0 text-body-secondary">Branches</a></li>
                    <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">Announcement</a></li>
            </ul>
        </div>

        <!-- Newsletter -->
        <div class="col-md-4 mb-3">
                <h5>Subscribe to our newsletter</h5>
                <p>Monthly digest of what's new and exciting from us.</p>
                <form method="POST">
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <input type="text" class="form-control" placeholder="Email address"required>
                    <button class="btn subscribe btn-primary" type="submit">Subscribe</button>
                </div>
</form>
                  </div>
        </footer>

        <!-- Copyright and Social Icons -->
        <div class="d-flex flex-column flex-sm-row justify-content-between py-4 border-top">
            <p class="mb-0">&copy; 2025 The Gurukul Academy, Inc. All rights reserved.</p>
            <ul class="list-unstyled d-flex">
                <li class="ms-3"><a href="https://twitter.com" target="_blank"><i class="bi bi-twitter text-dark fs-4"></i></a></li>
                <li class="ms-3"><a href="https://www.instagram.com" target="_blank"><i class="bi bi-instagram text-dark fs-4"></i></a></li>
                <li class="ms-3"><a href="https://www.facebook.com" target="_blank"><i class="bi bi-facebook text-dark fs-4"></i></a></li>
                <li class="ms-3"><a href="https://www.youtube.com" target="_blank"><i class="bi bi-youtube text-dark fs-4"></i></a></li>
                <li class="ms-3"><a href="https://wa.me/your-number" target="_blank"><i class="bi bi-whatsapp text-dark fs-4"></i></a></li>
            </ul>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>