<!<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

DOCTYPE html>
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
         <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="css/CoursePage.css">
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
                        <a class="nav-link active" href="CoursePage.php">Courses</a>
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
                    <a class="btn logsin btn-secondary" href="admin/login.php"> <i class="bi bi-person-plus-fill"></i> Admin Login</a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Section -->
    <header class="bg-primary text-white text-center py-4">
        <h1 class="display-12 fw-bold">Courses</h1>
    </header>

    
<!-- Icons -->
<h1 class="display-8 fw-bold text-center mt-5">Course Features</h1>
<section class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 course-f">
            <i class="bi bi-book-half fs-1"></i>
            <h5 class="mt-3">100% Syllabus Coverage</h5>
        </div>
        <div class="col-md-4 course-f">
            <i class="bi bi-person-workspace fs-1"></i>
            <h5 class="mt-3">Expert Faculty (IIT/NIT)</h5>
        </div>
        <div class="col-md-4 course-f">
            <i class="bi bi-lightbulb fs-1 fs-1"></i>
            <h5 class="mt-3">Interactive Quizzes & Games</h5>
        </div>
    </div>
    <div class="row text-center mt-4">
        <div class="col-md-4 course-f">
            <i class="bi bi-journal-check fs-1"></i>
            <h5 class="mt-3">Regular Tests & Doubt Sessions</h5>
        </div>
        <div class="col-md-4 course-f">
            <i class="bi bi-bar-chart fs-1"></i>
            <h5 class="mt-3">Performance Tracking</h5>
        </div>
        <div class="col-md-4 course-f">
            <i class="bi bi-file-earmark-text fs-1"></i>
            <h5 class="mt-3">Mock Tests & Past Papers</h5>
        </div>
    </div>
</section>
    
    <!-- Courses -->
    <h3 class="display-12 fw-bold lh-1 mb-4 text-center mt-5">Schools and Boards</h3>
    <div class="container">
        <div class="row g-4"> <!-- g-4 adds consistent gutter space between cards -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 4 </h1>
                        <p>Class 4 introduces young learners to structured education, focusing on interactive learning,
                            fundamental skill-building, and concept development. At this stage, children begin exploring
                            subjects in a more organized manner, fostering curiosity and critical thinking. Special
                            attention is
                            given to developing reading and comprehension skills, basic mathematical operations, and
                            environmental awareness. </p>
                        <ul>
                            <li>Subjects: English, Mathematics, Science, Social Studies, Marathi/Hindi</li>
                            <li>Medium: Semi-English & English</li>
                            <li>Board: Maharashtra State Board & CBSE</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 5 </h1>
                        <p>Class 5 emphasizes analytical skills, problem-solving, and logical reasoning while
                            reinforcing fundamental concepts. The science curriculum encourages
                            hands-on experiments, while social studies provide insights into historical events and
                            geographical knowledge. Group discussions, storytelling, and practice tests play a crucial
                            role in making learning effective and enjoyable.</p>
                        <ul>
                            <li>Subjects: English, Mathematics, Science, Social Studies, Marathi/Hindi</li>
                            <li>Storytelling, puzzles, group discussions</li>
                            <li>Hands-on science activities</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 6 </h1>
                        <p>In Class 6, students transition to in-depth subject understanding, preparing them for middle
                            school challenges. The curriculum introduces them to algebra and geometry, giving them a
                            logical approach to problem-solving. Science topics delve deeper into living organisms,
                            energy, and basic physics and chemistry concepts. History lessons cover ancient
                            civilizations, fostering an interest in historical events and their impact. </p>
                        <ul>
                            <li>Subjects: English, Mathematics, Science, Social Studies, Marathi/Hindi</li>
                            <li>Interactive digital learning, experiments</li>
                            <li>Critical thinking & logical reasoning</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 7 </h1>
                        <p>Class 7 refines analytical skills, enhances subject knowledge, and strengthens critical
                            thinking. Mathematics introduces algebraic expressions and geometry, requiring students to
                            apply logical reasoning. Science delves into nutrition, human body systems, and basic
                            electrical concepts, emphasizing real-life applications. This stage focuses on
                            developing independent learning skills, encouraging students to explore beyond textbooks.
                            Activities like project-based learning, quizzes, and team discussions.</p>
                        <ul>
                            <li>Quizzes, competitions, group learning</li>
                            <li>Practical science activities</li>
                            <li>Mathematics and reasoning focus</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn  card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 8 </h1>
                        <p>Class 8 deepens subject understanding while preparing students for high school and board
                            exams. The syllabus is structured to provide a smooth transition into higher secondary
                            education, with an increased focus on conceptual clarity and problem-solving techniques.
                            Mathematics covers advanced topics like probability and trigonometry basics, while science
                            introduces chemical reactions, force, and sound. Social studies highlight modern history and
                            economic principles.</p>
                        <ul>
                            <li>Project-based learning</li>
                            <li>Board exam-style assessments</li>
                            <li>Competitive exam preparation</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 9 </h1>
                        <p>Class 9 marks the beginning of an in-depth syllabus aligned with the board examination
                            structure. Focus on application-based learning, requiring
                            students to develop strong analytical and numerical skills. Science becomes more detailed,
                            covering physics, chemistry, and biology as separate sections.History
                            and civics provide deeper insights into democracy, world history, and governance. With
                            regular assessments, practice tests, and concept-based learning, students build the
                            confidence needed to excel in Class 10 board exams.</p>
                        <ul>
                            <li>Conceptual problem-solving</li>
                            <li>Regular unit tests</li>
                            <li>Pre-board exams</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center fw-bold">Class 10 </h1>
                        <p>lass 10 is focused on board exams, with a structured approach to syllabus completion and
                            revision. At this crucial stage, students undergo rigorous training in all subjects, with an
                            emphasis on time management and answering techniques. Mathematics covers advanced algebra,
                            probability, and trigonometry, while science deals with physics concepts like electricity
                            and magnetism, chemistry with carbon compounds, and biology with heredity and evolution.
                            Social studies topics cover Indian history, geography, and the constitution. The year
                            includes mock tests, doubt-clearing sessions, and previous years question paper discussions
                            to enhance exam readiness.</p>
                        <ul>
                            <li> Previous year question papers</li>
                            <li>Mock tests & doubt-solving</li>
                            <li>Exam time management</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <h3 class="display-12 fw-bold lh-1 mb-4 text-center mt-5">Science & Commerce</h3>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title text-center fw-bold">11 & 12 Science (NEET/JEE)</h4>
                        <p class="text-center">Specialized preparation for competitive exams.</p>
                        <p>Classes 11 and 12 form the foundation for competitive exams like JEE and NEET. The curriculum
                            is divided into PCM (Physics, Chemistry, Mathematics) for engineering aspirants and PCB
                            (Physics, Chemistry, Biology) for medical aspirants. These two years focus on advanced
                            problem-solving techniques, application-based learning, and extensive practice. Students are
                            trained with mock exams, structured study plans, and high-quality study material to ensure a
                            strong conceptual base</p>
                        <ul>
                            <li>JEE & NEET-oriented coaching</li>
                            <li>Advanced problem-solving</li>
                            <li> Weekly mock tests</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title text-center fw-bold">11 & 12 Commerce (CA/CS/Banking)</h4>
                        <p class="text-center">Training for foundational commerce exams.</p>
                        <p>Commerce students in Classes 11 and 12 build expertise in business studies, economics,
                            accounting, and statistics. The curriculum is designed for students aspiring for careers in
                            finance, banking, or professional courses like CA (Chartered Accountancy) and CS (Company
                            Secretary). Topics like financial management, market structures, and business law are
                            introduced. Practical case studies, business models, and real-life applications make the
                            learning process engaging</p>
                        <ul>
                            <li>Accounts, Business Studies, Economics</li>
                            <li>Case studies & concept-based learning</li>
                            <li>CA/CS Foundation exam preparation</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <h3 class="display-12 fw-bold lh-1 mb-4 text-center mt-5">JEE & NEET</h3>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title text-center fw-bold">JEE Advanced & JEE Main</h3>
                        <p class="text-center">Focused coaching for engineering aspirants.</p>
                        <p>JEE (Joint Entrance Examination) coaching is structured to help students achieve top ranks in
                            engineering entrance exams. With both one-year and two-year programs, students undergo
                            rigorous training in physics, chemistry, and mathematics. The focus is on conceptual
                            clarity, problem-solving techniques, and time management. Intensive doubt-clearing sessions,
                            daily practice problems, and mock tests ensure students develop a deep understanding of
                            competitive exam patterns.</p>
                        <ul>
                            <li>1-year & 2-year intensive programs</li>
                            <li>High-quality study material</li>
                            <li>Regular mock exams</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title text-center fw-bold">NEET (Medical Entrance Coaching)</h3>
                        <p class="text-center">Specialized coaching for medical aspirants.</p>
                        <p>NEET (National Eligibility cum Entrance Test) coaching is designed for aspiring medical
                            professionals. The syllabus includes physics, chemistry, and biology with an emphasis on
                            theoretical concepts, practical applications, and problem-solving skills. Students receive
                            AIIMS, JIPMER, and NEET-focused study material along with weekly practice tests. Interactive
                            doubt-solving sessions, detailed explanations of complex topics, and exam-oriented
                            strategies help students build confidence.</p>
                        <ul>
                            <li>Biology, Physics, and Chemistry focus</li>
                            <li>AIIMS, JIPMER, and NEET-oriented syllabus</li>
                            <li>Regular doubt-clearing sessions</li>
                        </ul>
                        <a href="AdmissionPage.php" class="btn card-course btn-danger text-center mt-3">Book a Free Demo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

     <!-- Callback Request -->
     <div class="container-fluid py-5">
        <div class="row">
                            <!-- Left Section: Information -->
                            <div class="col-md-6 p-4">
                                <h1 class="display-5 fw-bold mb-4 text-center">Connect with Us</h1>
                                <ul class="list-unstyled fs-5 m-4">
                                    <li class="mb-4"><i class="bi bi-pencil-square text-success me-2 fs-4"></i>Submit your details using the form.</li>
                                    <li class="mb-4"><i class="bi bi-clock-history text-info me-2 fs-4"></i>Our team will review your request promptly.</li>
                                    <li class="mb-4"><i class="bi bi-telephone-fill text-warning me-2 fs-4"></i>We’ll get in touch at your preferred time.</li>
                                    <li class="mb-4"><i class="bi bi-chat-dots text-danger me-2 fs-4"></i>Discuss your queries and get guidance.</li>
                                    <li class="mb-4"><i class="bi bi-stars text-primary me-2 fs-4"></i>Take the first step towards a brighter future!</li>
                                </ul>
                            </div>
                            <!-- Right Section: Form -->
                            <div class="col-md-6 p-4">
                            <form id="contactForm" method="post">
                                    <!-- First Name and Last Name in one line -->
                                    <div class="row g-2 mb-3">
                                        <div class="col">
                                            <input type="text" class="form-control form-control-lg" placeholder="First Name" name="firstName" required>
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control form-control-lg" placeholder="Last Name" name="lastName" required>
                                        </div>
                                    </div>
                                    <!-- Email Address -->
                                    <div class="mb-3">
                                        <input type="email" class="form-control form-control-lg" placeholder="Email Address" name="email" required>
                                    </div>
                                    <!-- Phone Number -->
                                    <div class="mb-3">
                                        <input type="tel" class="form-control form-control-lg" placeholder="Phone Number" name="phone" required>
                                    </div>
                                    <!-- Class Selection -->
                                    <div class="mb-3">
                                        <select class="form-select form-select-lg" name="classSelection" required>
                                            <option selected disabled>Select Class</option>
                                            <option value="4-10">Class 4 to 10</option>
                                            <option value="11-12">Class 11 and 12</option>
                                            <option value="jee-neet">JEE & NEET Foundation</option>
                                        </select>
                                    </div>
                                    <!-- Branch Selection -->
                                    <div class="mb-3">
                                        <select class="form-select form-select-lg" name="branchSelection" required>
                                            <option selected disabled>Select Branch</option>
                                            <option value="kanjurmarg">Kanjurmarg</option>
                                            <option value="panvel">Panvel</option>
                                            <option value="barc-mankhurd">BARC Mankhurd</option>
                                        </select>
                                    </div>
                                    <!-- Message Input -->
                                    <div class="mb-3">
                                        <textarea class="form-control form-control-lg" placeholder="Your Message" name="message" rows="3"></textarea>
                                    </div>
                                    <!-- Submit Button -->
                                    <button class="w-100 btn btn-primary btn-lg" type="submit">Request a Call</button>
                                    <small class="text-muted d-block mt-3 text-center">Your privacy matters. We use your details only to contact you.</small>
                                </form>
                            </div>
                        </div>
                    </div>
                    <hr>
                    
    <!-- Footer  -->
    <div class="container">
        <footer class="row py-5">
            <!-- Logo -->
            <div class="col-md-3 mb-4">
                <a href="#"><img src="images/LOGO.png" alt="Logo" class="img-fluid" style="max-height: 100px;"></a>
            </div>

            <!-- Spacer -->
            <div class="col-md-1 mb-3"></div>

            <!-- About Us Links -->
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

            <!-- Important Links -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>