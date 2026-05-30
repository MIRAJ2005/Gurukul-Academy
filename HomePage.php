<?php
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
    <!-- <script src="js\script.js"> -->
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
                        <a class="nav-link active" href="HomePage.php">Home</a>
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
                        <a class="nav-link" href="ContactPage.php">Contact Us</a>
                    </li>
                </ul>
                <div class="logregister">
                    <a class="btn logsin btn-secondary" href="user/login.php"> <i class="bi bi-box-arrow-in-right"></i> Student Login</a>
                    <a class="btn logsin btn-secondary" href="admin/login.php"> <i class="bi bi-person-plus-fill"></i>  Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Animation -->
    <div id="heroCarousel" class="carousel slide carousel-fade hero-section" data-bs-ride="carousel">
    
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>
    
        <!-- Slides -->
        <div class="carousel-inner">
            <div class="carousel-item hero-item active">
                <img src="images/achivements.jpg" class="d-block w-100" alt="Student Achievements">
                <div class="carousel-caption hero-caption">
                    <h1>From Classrooms to Success Stories</h1>
                    <p>Top results with expert guidance.</p>
                    <a href="ResultsPage.php" class="btn btn-success">View Results</a>
                </div>
            </div>
    
            <div class="carousel-item hero-item">
                <img src="images/q2.jpg" class="d-block w-100" alt="Quality Education">
                <div class="carousel-caption hero-caption">
                    <h1>Quality Education for Every Student</h1>
                    <p>Expert faculty and innovative learning methods.</p>
                    <a href="AboutPage.php" class="btn btn-primary">Learn More</a>
                </div>
            </div>
    
            <div class="carousel-item hero-item">
                <img src="images/carrer.jpg" class="d-block w-100" alt="Career Growth">
                <div class="carousel-caption hero-caption">
                    <h1>Shape Your Future with Us</h1>
                    <p>Comprehensive courses designed for career success.</p>
                    <a href="CoursePage.php" class="btn btn-success">Explore Courses</a>
                </div>
            </div>
    
            <div class="carousel-item hero-item">
                <img src="images/join.webp" class="d-block w-100" alt="Join Us">
                <div class="carousel-caption hero-caption">
                    <h1>Join Our Learning Community</h1>
                    <p>Admissions are open, Apply Now!</p>
                    <a href="AdmissionPage.php" class="btn btn-warning">Apply Now</a>
                </div>
            </div>
        </div>
    
        <!-- Navigation Arrows -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
        
    <!-- Our Courses and programs -->
    <h1 class="display-5 fw-bold lh-1 mb-5 mt-5 text-center">Our Courses and Programs</h1>
    <div class="container">
        <div class="row g-4"> <!-- g-4 adds consistent gutter space between cards -->
            <div class="col-md-4">
                <div class="card course-card h-100 shadow-sm">
                    <i class="bi bi-book icon-course"></i>
                    <div class="card-body course-card">
                        <h5 class="card-title fw-bold">Schools & Boards (4th to 10th)</h5>
                        <p class="card-text">"We offer a well-structured curriculum for Maharashtra State Board and CBSE
                            students from 4th to 10th grade. Our interactive teaching methods focus on conceptual
                            clarity, critical thinking, and skill development. With regular assessments, hands-on
                            activities, and experienced educators, we ensure students build a strong academic foundation
                            for future success."
                        </p>
                        <a href="CoursePage.php" class="btn btn-course btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card course-card h-100 shadow-sm">
                    <i class="bi bi-mortarboard icon-course"></i>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Science & Commerce (11th & 12th)</h5>
                        <p class="card-text">"Our Science & Commerce programs for 11th and 12th grade are designed to
                            prepare students for higher education and competitive exams. With expert faculty, advanced
                            study materials, and personalized mentoring, we focus on in-depth concept clarity,
                            analytical reasoning, and career-oriented guidance to help students achieve their academic
                            goals."</p>
                        <a href="CoursePage.php" class="btn btn-course btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card course-card h-100 shadow-sm">
                    <i class="bi bi-lightbulb icon-course"></i>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Foundation, Medical & Engineering</h5>
                        <p class="card-text">"Our foundation program for NEET, JEE, and Olympiads equips students with
                            specialized training, concept-driven learning, and strategic problem-solving techniques. We
                            provide detailed mock tests, exam simulations, and in-depth subject coaching to help
                            students excel in national-level competitive exams and secure admissions to top medical and
                            engineering institutes."</p>
                        <a href="CoursePage.php" class="btn btn-course btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <a href="CoursePage.php"
                    class="btn btn-course btn-danger fw-bold lh-1 mb-4 text-center w-auto px-3 py-2">Explore All
                    Courses</a>
            </div>
        </div>
    </div>

    <!-- Banner students -->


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
            <form id="contactForm" method="post" class="needs-validation" novalidate>
        <div class="row g-2 mb-3">
            <div class="col">
                <input type="text" class="form-control form-control-lg" placeholder="First Name" name="firstName" required>
                <div class="invalid-feedback">Please enter your first name.</div>
            </div>
            <div class="col">
                <input type="text" class="form-control form-control-lg" placeholder="Last Name" name="lastName" required>
                <div class="invalid-feedback">Please enter your last name.</div>
            </div>
        </div>
        <div class="mb-3">
            <input type="email" class="form-control form-control-lg" placeholder="Email Address" name="email" required>
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>
        <div class="mb-3">
            <input type="tel" class="form-control form-control-lg" placeholder="Phone Number" name="phone" required>
            <div class="invalid-feedback">Please enter your phone number.</div>
        </div>
        <div class="mb-3">
            <select class="form-select form-select-lg" name="classSelection" required>
                <option selected disabled value="">Select Class</option>
                <option value="4-10">Class 4 to 10</option>
                <option value="11-12">Class 11 and 12</option>
                <option value="jee-neet">JEE & NEET Foundation</option>
            </select>
            <div class="invalid-feedback">Please select a class.</div>
        </div>
        <div class="mb-3">
            <select class="form-select form-select-lg" name="branchSelection" required>
                <option selected disabled value="">Select Branch</option>
                <option value="kanjurmarg">Kanjurmarg</option>
                <option value="panvel">Panvel</option>
                <option value="barc-mankhurd">BARC Mankhurd</option>
            </select>
            <div class="invalid-feedback">Please select a branch.</div>
        </div>
        <div class="mb-3">
            <textarea class="form-control form-control-lg" placeholder="Your Message" name="message" rows="3"></textarea>
        </div>
        <button class="w-100 btn btn-primary btn-lg" type="submit">Request a Call</button>
        <small class="text-muted d-block mt-3 text-center">Your privacy matters. We use your details only to contact you.</small>
    </form>
            </div>
        </div>
    </div>


    <!-- Feedback -->
    <div class="container py-5">
        <h2 class="display-5 text-center fw-bold mb-5">Student's Feedbacks</h2>
        <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row text-center">
                        <div class="col-lg-4 mb-4">
                            <img src="images/face4.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">Ajit Yadav</h4>
                            <p class="text-muted fw-bold">Class 10 - Kanjurmarg Branch</p>
                            <p>"The teachers are very supportive and the learning environment is excellent. I improved a
                                lot!"</p>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <img src="images/face3.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">Rehan kadari</h4>
                            <p class="text-muted fw-bold">Class 12 - Panvel Branch</p>
                            <p>"Great experience! The notes and guidance helped me score better in my exams."</p>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <img src="images/face1.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">AbuSufiyan Shaikh</h4>
                            <p class="text-muted fw-bold">JEE Foundation - BARC Mankhurd</p>
                            <p>"The live doubt sessions and personalized attention made a huge difference in my
                                preparation."</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row text-center">
                        <div class="col-lg-4 mb-4">
                            <img src="images/face5.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">Faisal Ansari</h4>
                            <p class="text-muted fw-bold">Class 9 - Kanjurmarg Branch</p>
                            <p>"I loved the interactive sessions and the supportive environment."</p>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <img src="images/face2.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">Divya Sawant</h4>
                            <p class="text-muted fw-bold">Class 11 - Panvel Branch</p>
                            <p>"The practice tests and feedback helped me a lot in my preparations."</p>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <img src="images/face6.jpeg" class="rounded-circle mb-3" alt="Student Photo">
                            <h4 class="fw-bold">Akhilesh Yadav</h4>
                            <p class="text-muted fw-bold">NEET Foundation - BARC Mankhurd</p>
                            <p>"Highly recommended! The teachers are very dedicated and helpful."</p>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

       <!-- Free Demo Class Section -->
    <section class="demo-class bg-light py-5 text-center">
        <h2>Experience Our Expert Teaching – Join a Free Demo Class!</h2>
        <a href="AdmissionPage.php" class="btn demo-btn btn-danger mt-3">Book a Free Demo</a>
    </section>

    <!-- FAQS -->
    <section class="container my-5">
        <div class="text-center">
            <h2 class="section-title display-5 text-center fw-bold mb-5">Frequently Asked Questions</h2>
            <h5 class="lh-1 mb-4 text-center">Find answers to common queries about our institute.</h5>
        </div>

        <div class="accordion" id="faqAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        What courses do you offer?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We offer a variety of courses including school-level coaching (grades 4 to 12), JEE & NEET
                        foundation, and competitive exam preparation.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">
                        How can I enroll in a course?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can enroll by visiting our website, filling out the contact or demo lecture form, or
                        visiting our institute's branch for offline registration.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq3">
                        Do you provide online classes?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We provide offline classes for students, offering a flexible and convenient learning experience.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq4">
                        What is the fee structure?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        The fee structure varies depending on the course. Please contact our admission office for
                        detailed information.
                    </div>
                </div>
            </div>
            <!-- FAQ 5 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq6">
                        What are the qualifications of your faculty?
                    </button>
                </h2>
                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Our faculty consists of experienced professionals, including IIT/NIT alumni and expert educators
                        with years of teaching experience.
                    </div>
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq7">
                        Do you provide study materials?
                    </button>
                </h2>
                <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, we provide high-quality study materials, notes, and online resources to help students excel
                        in their studies.
                    </div>
                </div>
            </div>

            <!-- FAQ 7 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq8">
                        Can I take a demo class before enrolling?
                    </button>
                </h2>
                <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, we offer free demo classes for students to experience our teaching methodology before
                        enrolling.
                    </div>
                </div>
            </div>

            <!-- FAQ 8 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading9">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq9">
                        What is the batch size for classes?
                    </button>
                </h2>
                <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We maintain small batch sizes to ensure personalized attention for each student.
                    </div>
                </div>
            </div>

            <!-- FAQ 9 -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqHeading10">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq10">
                        How can I contact the institute?
                    </button>
                </h2>
                <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        You can contact us via phone, email, or by visiting our branches. Our contact details are
                        available on our website.
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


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
                    <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">News and Updates</a>
                    </li>
                    <li class="nav-item mb-2"><a href="GalleryPage.php" class="nav-link p-0 text-body-secondary">Gallery</a></li>
                    <li class="nav-item mb-2"><a href="GalleryPage.php" class="nav-link p-0 text-body-secondary">Blogs</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-3">
                <h5>Important Links</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">Notifications</a>
                    </li>
                    <li class="nav-item mb-2"><a href="CoursePage.php" class="nav-link p-0 text-body-secondary">Courses</a></li>
                    <li class="nav-item mb-2"><a href="AdmissionPage.php" class="nav-link p-0 text-body-secondary">Admissions</a></li>
                    <li class="nav-item mb-2"><a href="ContactPage.php" class="nav-link p-0 text-body-secondary">Branches</a></li>
                    <li class="nav-item mb-2"><a href="NoticePage.php" class="nav-link p-0 text-body-secondary">Announcement</a></li>
                </ul>
            </div>
            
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
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class_selection = $_POST['classSelection'];
    $branch_selection = $_POST['branchSelection'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_form (first_name, last_name, email, phone, class_selection, branch_selection, message)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$first_name, $last_name, $email, $phone, $class_selection, $branch_selection, $message]);
    echo "success";
}
exit();
?>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.history.back();</script>";
        exit;
    }

    try {
        // Check if already exists
        $stmt = $dbh->prepare("SELECT id FROM newsletter_subscribers WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<script>alert('This email is already subscribed.'); window.history.back();</script>";
        } else {
            // Insert into correct table
            $stmt = $dbh->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            echo "<script>alert('Thank you for subscribing!'); window.history.back();</script>";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    echo "<script>alert('Email not found.'); window.history.back();</script>";
}
?>

<script>
    (function () {
        'use strict';
        const form = document.querySelector('#contactForm');
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    })();
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
</body>

</html>