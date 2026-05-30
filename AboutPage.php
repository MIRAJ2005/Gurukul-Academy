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
    <link rel="stylesheet" href="css/AboutPage.css">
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
                        <a class="nav-link" href="ResultsPage.php">Results</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="AboutPage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ContactPage.php">Contact Us</a>
                    </li>
                </ul>
                <div class="logregister">
                    <a class="btn logsin btn-secondary" href="user/login.php"> <i
                            class="bi bi-box-arrow-in-right"></i> Student Login</a>
                    <a class="btn logsin btn-secondary" href="admin/login.php"> <i
                            class="bi bi-person-plus-fill"></i> Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Section -->
    <header class="bg-primary text-white text-center py-4">
        <h1 class="display-12 fw-bold">About Us</h1>
    </header>

    <!-- About Us -->
    <div class="container">
        <div class="row  align-items-center g-5 py-5">
            <div class="col-lg-6">
                <h3 class="fw-bold">Welcome to Gurukul Academy!</h3>
                <p>At Gurukul Academy, we believe that every student has the potential to achieve
                    greatness. Established
                    with a vision to provide quality education and holistic development, our institute is dedicated to
                    nurturing young minds and guiding them towards success.</p>
                <p>We offer comprehensive coaching for students from grades 4 to 10, as well as 11th and
                    12th science streams. Our specialized JEE and NEET Foundation Classes are conducted by experienced
                    teachers from IITs and NITs, ensuring a strong foundation and competitive edge for aspiring
                    engineers and doctors.</p>
            </div>
            <div class="col-lg-6">
                <img src="images/classroom-2093743.jpg" class="img-fluid rounded-5 imghomeabout" alt="Bootstrap Themes"
                    loading="lazy">
            </div>
        </div>
    </div>

    <!-- CEO Address -->
    <section class="container my-3">
        <div class="row align-items-center">
            <div class="col-md-4">
                <img src="images/face4.jpeg" class="img-fluid rounded-5 shadow" alt="CEO">
            </div>
            <div class="col-md-8">
                <h2 class="fw-bold display-8">CEO’s Address</h2>
                <p>"At Gurukul Academy, we believe in nurturing every student's potential through innovative teaching
                    methods and personalized attention. Our mission is to inspire excellence and cultivate lifelong
                    learners."</p>
                <p>- <strong>Mr. Miraj Ansari</strong></p>
            </div>
        </div>
    </section>

    <!-- Student Life -->
    <section class="container my-5 mt-5">
        <div class="section-title text-center">
            <h2 class="display-8 fw-bold lh-1 mb-4 text-center">Student's Life</h2>
            <p>Explore the vibrant and enriching student experiences at Gurukul Academy.</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4 s-life">
                <div class="icon-circle display-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5 class="fw-bold">Clubs and Activities</h5>
                <p>A wide range of extracurricular activities to hone your skills.</p>
            </div>
            <div class="col-md-4 s-life">
                <div class="icon-circle display-3">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <h5 class="fw-bold">Supportive Community</h5>
                <p>Join a nurturing community that fosters growth and collaboration.</p>
            </div>
            <div class="col-md-4 s-life">
                <div class="icon-circle">
                    <i class="bi bi-award-fill display-3"></i>
                </div>
                <h5 class="fw-bold">Recognitions</h5>
                <p>Award-winning programs that elevate student experiences.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose -->
    <div class="container text-center my-5">
        <h1 class="display-5 fw-bold lh-1 mb-4 text-center mt-3">Why Choose Gurukul Academy?</h1>
        <p class="display-7 fw-bold lh-1 mb-4 text-center">Discover the key benefits of learning with Gurukul Academy
        </p>
        <div class="row ">
            <div class="col-md-4">
                <div class="card border-0 whychoose shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-person-badge display-4 text-primary mb-3"></i>
                        <h5 class="card-title">Experienced Faculty</h5>
                        <p class="card-text">Learn from IIT and NIT qualified teachers with personalized attention in
                            small batches.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 whychoose  shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-book display-4 text-success mb-3"></i>
                        <h5 class="card-title">Comprehensive Courses</h5>
                        <p class="card-text">Offering classes for Grades 4-12, including JEE and NEET Foundation
                            courses.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 whychoose shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-trophy display-4 text-warning mb-3"></i>
                        <h5 class="card-title">Proven Success</h5>
                        <p class="card-text">Consistent top results and success stories of students achieving their
                            goals.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 whychoose  shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-person-check display-4 text-info mb-3"></i>
                        <h5 class="card-title">Personalized Attention</h5>
                        <p class="card-text">Small batch sizes ensuring individual attention and doubt resolution.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 whychoose shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-journal-check display-4 text-dark mb-3"></i>
                        <h5 class="card-title">Focused Preparation</h5>
                        <p class="card-text">Specialized coaching for JEE, NEET, and other competitive examinations.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 whychoose  shadow h-100">
                    <div class="card-body">
                        <i class="bi bi-display display-4 text-danger mb-3"></i>
                        <h5 class="card-title">Modern Learning Tools</h5>
                        <p class="card-text">Integration of technology with traditional teaching methods for enhanced
                            learning.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mission Vision Values -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="text-center mb-4 fw-bold display-8">Our Journey</h2>
            <p class="text-muted">Rooted in tradition, driven by innovation.</p>
            <div class="border-bottom border-primary w-25 mx-auto"></div>
        </div>

        <div class="row">
            <!-- History -->
            <div class="col-md-6">
                <div class="card border-0 shadow-lg p-4 bg-success text-white">
                    <div class="card-body jon">
                        <h4 class="fw-semibold"><i class="bi bi-clock-history me-2"></i> History</h4>
                        <p>Founded in 2010, Gurukul Academy has grown to become a beacon of educational excellence,
                            nurturing thousands of students with world-class education.</p>
                    </div>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-md-6">
                <div class="card border-0 shadow-lg p-4 bg-info  text-white">
                    <div class="card-body">
                        <h4 class="fw-semibold"><i class="bi bi-eye me-2"></i> Vision</h4>
                        <p>To be a globally recognized institution that fosters innovation, critical thinking, and
                            leadership in students, empowering them with knowledge and skills for a successful future.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Values -->
            <div class="col-md-6">
                <div class="card border-0 shadow-lg p-4 bg-primary text-white">
                    <div class="card-body">
                        <h4 class="fw-semibold"><i class="bi bi-award me-2"></i> Values</h4>
                        <p>We uphold Integrity, Innovation, Inclusivity, and Excellence as the foundation of our
                            education system, ensuring students receive a holistic and ethical learning experience.</p>
                    </div>
                </div>
            </div>

            <!-- Mission -->
            <div class="col-md-6">
                <div class="card border-0 shadow-lg p-4 bg-danger text-white">
                    <div class="card-body">
                        <h4 class="fw-semibold"><i class="bi bi-bullseye me-2"></i> Mission</h4>
                        <p>To empower students to achieve their full potential by providing quality education, fostering
                            lifelong learning, and preparing them for future success.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Meet Our Faculty -->
    <section class="container my-5">
        <h2 class="text-center mb-4 fw-bold display-8">Meet Our Faculty</h2>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card faculty-card shadow-lg border-0 text-center">
                    <img src="images/face4.jpeg" class="card-img-top mx-auto mt-3" alt="Vaishali Timbadia" width="150"
                        height="175">
                    <div class="card-body">
                        <h4 class="fw-semibold text-dark fw-bold">Vishal Yadav</h4>
                        <p class="fw-500">Physics | 8+ Years Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card faculty-card shadow-lg border-0 text-center">
                    <img src="images/face6.jpeg" class="card-img-top mx-auto mt-3" alt="Vaishali Timbadia" width="150"
                        height="175">
                    <div class="card-body">
                        <h4 class="fw-semibold text-dark fw-bold">Abhishek Sharma</h4>
                        <p class="">Chemistry | 12+ Years Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card faculty-card shadow-lg border-0 text-center">
                    <img src="images/face1.jpeg" class="card-img-top  mx-auto mt-3" alt="Vaishali Timbadia" width="150"
                        height="175">
                    <div class="card-body">
                        <h4 class="fw-semibold text-dark fw-bold">Rahul Kumar</h4>
                        <p class="text-muted">Mathematics | 10+ Years Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="text-center">
        <a href="GalleryPage.php"
            class="btn btn-course btn-danger fw-bold lh-1 mb-4 text-center w-auto px-3 py-2">View More</a>
    </div>





    <hr>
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