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
    <link rel="stylesheet" href="css/AdmissionPage.css">
    <!-- <script src="js/script.js"></script> -->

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
                        <a class="nav-link active" href="AdmissionPage.php">Admission</a>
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
  <h1 class="display-12 fw-bold">Admissions</h1>
</header>
    
<!-- Student Detail -->
<div class="container mt-5">
    <h6 class="text-center display-6 fw-bold">Reserve Your Free Demo Class</h6>
    <form id="admissionForm" method="post">
      <h6 class="text-center fw-bold mt-5 fs-5 mb-5">Student Details</h6>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">First Name</label>
          <input type="text" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Email ID</label>
          <input type="email" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Phone Number</label>
          <input type="tel" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Gender</label>
          <select class="form-select" required>
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Date of Birth</label>
          <input type="date" class="form-control" required>
        </div>
     
      <!-- Course and Branches -->
      <h5 class="text-center fw-bold mt-5 fs-5 mb-5">Course & Branch Selection</h5>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="schoolCourses" class="form-label">Select Courses</label>
          <select id="schoolCourses" class="form-select">
            <option value="">Select Class</option>
            <option value="4th">4th (State/CBSE)</option>
            <option value="5th">5th (State/CBSE)</option>
            <option value="6th">6th (State/CBSE)</option>
            <option value="7th">7th (State/CBSE)</option>
            <option value="8th">8th (State/CBSE)</option>
            <option value="9th">9th (State/CBSE)</option>
            <option value="10th">10th (State/CBSE)</option>
            <option value="11th Science">11th Science (State/CBSE)</option>
            <option value="11th Commerce">11th Commerce (State/CBSE)</option>
            <option value="12th Science">12th Science (State/CBSE)</option>
            <option value="12th Commerce">12th Commerce (State/CBSE)</option>
            <option value="">Select Course</option>
            <option value="JEE">JEE Main & Advanced</option>
            <option value="NEET">NEET Preparation</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Select Branch</label>
          <select class="form-select" required>
            <option value="">Choose...</option>
            <option value="Kanjurmarg">Kanjurmarg - XYZ Road, Near Station, Mumbai - 400042</option>
            <option value="Panvel">Panvel - ABC Complex, Opp. Mall, Navi Mumbai - 410206</option>
            <option value="BARC Mankhurd">BARC Mankhurd - DEF Nagar, Main Road, Mumbai - 400088</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Select Date</label>
          <input type="date" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Time Slot</label>
          <select class="form-select">
            <option disabled selected>Select Time Slot</option>
            <option>08:00 AM - 09:00 AM</option>
            <option>09:00 AM - 10:00 AM</option>
            <option>10:00 AM - 11:00 AM</option>
            <option>11:00 AM - 12:00 PM</option>
            <option>12:00 PM - 01:00 PM</option>
            <option>02:00 PM - 03:00 PM</option>
            <option>03:00 PM - 04:00 PM</option>
            <option>04:00 PM - 05:00 PM</option>
            <option>05:00 PM - 06:00 PM</option>
            <option>06:00 PM - 07:00 PM</option>
            <option>07:00 PM - 08:00 PM</option>
            <option>08:00 PM - 09:00 PM</option>
          </select>
        </div>
      </div>
      <div class="text-center mt-5 mb-5">
      <button type="submit" class="btn btn-success">Submit Application</button>
      <button type="reset" class="btn btn-danger">Reset Application</button>
      </div>
    </form>
  </div>
  <hr>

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
              
              <!-- Footer -->
            <div class="container">
                <footer class="row py-5">
                    <!-- Logo -->
                    <div class="col-md-3 mb-4">
                        <a href="#"><img src="images/LOGO.png" alt="Logo" class="img-fluid"
                                style="max-height: 100px;"></a>
                    </div>

                    <!-- Spacer -->
                    <div class="col-md-1 mb-3"></div>

                    <!-- About Us Links -->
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

                    <!-- Important Links -->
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
            <?php
include 'dbconnection.php'; // Ensure this has $conn = new mysqli(...);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $gender     = $_POST['gender'];
    $dob        = $_POST['dob'];
    $course     = $_POST['course'];
    $branch     = $_POST['branch'];
    $preferred_date = $_POST['preferred_date'];
    $time_slot  = $_POST['time_slot'];

    $sql = "INSERT INTO demo_classes 
            (first_name, last_name, email, phone, gender, dob, course, branch, preferred_date, time_slot) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $first_name, $last_name, $email, $phone, $gender, $dob, $course, $branch, $preferred_date, $time_slot);

    if ($stmt->execute()) {
        echo "<script>alert('Application Submitted Successfully!'); window.location.href='thankyou.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>