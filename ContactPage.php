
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
    <link rel="stylesheet" href="css/ContactPage.css">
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
                        <a class="nav-link" href="AboutPage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ContactPage.php">Contact Us</a>
                    </li>
                </ul>
                <div class="logregister">
                    <a class="btn logsin btn-secondary" href="user/login.php"> <i class="bi bi-box-arrow-in-right"></i> Student Login</a>
                    <a class="btn logsin btn-secondary" href="admin/login.php"> <i class="bi bi-person-plus-fill"></i> Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Section -->
    <header class="bg-primary text-white text-center py-4">
        <h1 class="display-12 fw-bold">Contact Us</h1>
    </header>

    <!-- Branches Section -->
    <div class="container my-5">
        <h2 class="text-center display-6 fw-bold mb-4">Our Branches</h2>
    
        <!-- Kanjurmarg Branch -->
        <div class="row featurette mb-5">
            <div class="col-md-7">
                <h3 class="fw-bold">Head Office - Kanjurmarg</h3>
                <p><i class="bi bi-geo-alt-fill"></i> Kanjurmarg, Mumbai, Maharashtra</p>
                <p><i class="bi bi-telephone-fill"></i> (+91) 9876543210</p>
                <p><i class="bi bi-telephone-fill"></i> (+91) 9123456789</p>
                <p><i class="bi bi-envelope-fill"></i> contact@gurukulacademy.co</p>
                <p><i class="bi bi-clock-fill"></i> Monday - Saturday: 10 AM to 6 PM <br> Sunday: 10 AM to 5 PM</p>
            </div>
            <div class="col-md-5">
                <iframe class="w-100 rounded-3 shadow-sm" height="250" 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.5276007597063!2d72.92284527404462!3d19.12836915032863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c76259621f3b%3A0x799b5147c91e900f!2sGurukul%20Academy!5e0!3m2!1sen!2sin!4v1740157038709!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade
                    allowfullscreen"></iframe>
            </div>
        </div>

        <!-- BARC Mankhurd Branch -->
        <div class="row featurette mb-5">
            <div class="col-md-5 order-md-1">
                <iframe class="w-100 rounded-3 shadow-sm" height="250"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15084.816637901924!2d72.88654208250375!3d19.054759296432387!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c98144222193%3A0xdaf4e72b4bf1b147!2sGurukul%20IIT%20Academy!5e0!3m2!1sen!2sin!4v1740157183930!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade
                    allowfullscreen"></iframe>
            </div>
            <div class="col-md-7 order-md-2 text-md-start text-center"> <!-- Text now on the right -->
                <h3 class="fw-bold">BARC Branch</h3>
                <p class="mb-2"><i class="bi bi-geo-alt-fill"></i> BARC, Mumbai, Maharashtra</p>
                <p class="mb-2"><i class="bi bi-telephone-fill"></i> (+91) 8765432109</p>
                <p class="mb-2"><i class="bi bi-telephone-fill"></i> (+91) 9988776655</p>
                <p class="mb-2"><i class="bi bi-envelope-fill"></i> contact@gurukulacademy.co</p>
                <p class="mb-2"><i class="bi bi-clock-fill"></i> Monday - Saturday: 10 AM to 6 PM</p>
                <p><i class="bi bi-clock-fill"></i> Sunday: 10 AM to 5 PM</p>
            </div>
        </div>
        
        <!-- Panvel Branch -->
        <div class="row featurette mb-5">
            <div class="col-md-7">
                <h3 class="fw-bold">Panvel Branch</h3>
                <p><i class="bi bi-geo-alt-fill"></i> Panvel, Maharashtra</p>
                <p><i class="bi bi-telephone-fill"></i> (+91) 7654321098</p>
                <p><i class="bi bi-telephone-fill"></i> (+91) 8877665544</p>
                <p><i class="bi bi-envelope-fill"></i> contact@gurukulacademy.co</p>
                <p><i class="bi bi-clock-fill"></i> Monday - Saturday: 10 AM to 6 PM <br> Sunday: 10 AM to 5 PM</p>
            </div>
            <div class="col-md-5">
                <iframe class="w-100 rounded-3 shadow-sm" height="250" 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15091.17107204588!2d73.11412395541993!3d18.9847574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7e9fa940afc35%3A0xaeca86f973696222!2sGurukul%20Academy!5e0!3m2!1sen!2sin!4v1740157289515!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade
                    allowfullscreen"></iframe>
            </div>
        </div>
    
    </div>








 <!-- Callback Request -->
 <div class="container-fluid py-5">
    <div class="row">
        <div class="col-md-6 p-4">
            <h1 class="display-5 fw-bold mb-4 text-center" id="contact">Connect with Us</h1>
            <ul class="list-unstyled fs-5 m-4">
                <li class="mb-4"><i class="bi bi-pencil-square text-success me-2 fs-4"></i>Submit your details using
                    the form.</li>
                <li class="mb-4"><i class="bi bi-clock-history text-info me-2 fs-4"></i>Our team will review your
                    request promptly.</li>
                <li class="mb-4"><i class="bi bi-telephone-fill text-warning me-2 fs-4"></i>We’ll get in touch at
                    your preferred time.</li>
                <li class="mb-4"><i class="bi bi-chat-dots text-danger me-2 fs-4"></i>Discuss your queries and get
                    guidance.</li>
                <li class="mb-4"><i class="bi bi-stars text-primary me-2 fs-4"></i>Take the first step towards a
                    brighter future!</li>
            </ul>
        </div>
        <div class="col-md-6 p-4">
            <form id="contactForm" method="post">
                <div class="row g-2 mb-3">
                    <div class="col">
                        <input type="text" class="form-control form-control-lg" placeholder="First Name"
                            name="firstName" required>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control form-control-lg" placeholder="Last Name"
                            name="lastName" required>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control form-control-lg" placeholder="Email Address"
                        name="email" required>
                </div>
                <div class="mb-3">
                    <input type="tel" class="form-control form-control-lg" placeholder="Phone Number" name="phone"
                        required>
                </div>
                <div class="mb-3">
                    <select class="form-select form-select-lg" name="classSelection" required>
                        <option selected disabled>Select Class</option>
                        <option value="4-10">Class 4 to 10</option>
                        <option value="11-12">Class 11 and 12</option>
                        <option value="jee-neet">JEE & NEET Foundation</option>
                    </select>
                </div>
                <div class="mb-3">
                    <select class="form-select form-select-lg" name="branchSelection" required>
                        <option selected disabled>Select Branch</option>
                        <option value="kanjurmarg">Kanjurmarg</option>
                        <option value="panvel">Panvel</option>
                        <option value="barc-mankhurd">BARC Mankhurd</option>
                    </select>
                </div>
                <div class="mb-3">
                    <textarea class="form-control form-control-lg" placeholder="Your Message" name="message"
                        rows="3"></textarea>
                </div>
                <button class="w-100 btn btn-primary btn-lg" type="submit">Request a Call</button>
                <small class="text-muted d-block mt-3 text-center">Your privacy matters. We use your details only to
                    contact you.</small>
            </form>
        </div>
    </div>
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
            <li class="nav-item mb-2"><a href="NoticePage.html" class="nav-link p-0 text-body-secondary">Notifications</a></li>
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