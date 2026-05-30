<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) 
  {
    $stuid=$_POST['stuid'];
    $password=md5($_POST['password']);
    $sql ="SELECT StuID,ID,StudentClass FROM tblstudent WHERE (UserName=:stuid || StuID=:stuid) and Password=:password";
    $query=$dbh->prepare($sql);
    $query-> bindParam(':stuid', $stuid, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['sturecmsstuid']=$result->StuID;
$_SESSION['sturecmsuid']=$result->ID;
$_SESSION['stuclass']=$result->StudentClass;
}

  if(!empty($_POST["remember"])) {
//COOKIES for username
setcookie ("user_login",$_POST["stuid"],time()+ (10 * 365 * 24 * 60 * 60));
//COOKIES for password
setcookie ("userpassword",$_POST["password"],time()+ (10 * 365 * 24 * 60 * 60));
} else {
if(isset($_COOKIE["user_login"])) {
setcookie ("user_login","");
if(isset($_COOKIE["userpassword"])) {
setcookie ("userpassword","");
        }
      }
}
$_SESSION['login']=$_POST['stuid'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
  
    <title>Gurukul Academy</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
     <!-- Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
   <style>
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Open Sans", serif;
}

/* Nav Bar */
.navbar-nav{
    font-weight:900;
    color: black;
    font-size:1rem;
    margin-left: 20rem;
}
.navbar{
  background-color: rgb(245, 239, 239);
}
.nav-link:hover{
  background-color:white;
  color: black;
  border-radius: 100%;

}

.subscribe:hover{
    background-color: white;
    color: #0056b3;
  }
  .subscribe:hover{
  background-color: white;
  color: #0056b3;
}
 



    </style>
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
<link rel="stylesheet" href="css/style.css">
   
  </head>
  <body>
  <nav class="navbar sticky-top navbar-expand-xl">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="Images/LOGO.png" class="logo d-inline-block align-text-top">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="../HomePage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../CoursePage.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../AdmissionPage.php">Admission</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../GalleryPage.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../ResultsPage.php">Results</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../AboutPage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../ContactPage.php">Contact Us</a>
                    </li>
              </ul>
</div>
</div>
</nav>
              


    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
          <div class="row flex-grow">
            <div class="col-lg-4 mx-auto">
              <div class="auth-form-light text-left p-5">
                <div class="brand-logo" align="center" style="font-weight:bold">
     Student Log In Account
                </div>
                <h6 class="font-weight-light text-center">Sign In To Continue.</h6>
                <form class="pt-3" id="login" method="post" name="login">
                  <div class="form-group">
                    <input type="text" class="form-control form-control-lg" placeholder="enter your student id or username" required="true" name="stuid" value="<?php if(isset($_COOKIE["user_login"])) { echo $_COOKIE["user_login"]; } ?>" >
                  </div>
                  <div class="form-group">
                    
                    <input type="password" class="form-control form-control-lg" placeholder="enter your password" name="password" required="true" value="<?php if(isset($_COOKIE["userpassword"])) { echo $_COOKIE["userpassword"]; } ?>">
                  </div>
                  <div class="mt-3">
                    <button class="btn btn-success btn-block loginbtn" name="login" type="submit">Login</button>
                  </div>
                  <div class="my-2 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                      <label class="form-check-label text-muted">
                        <input type="checkbox" id="remember" class="form-check-input" name="remember" <?php if(isset($_COOKIE["user_login"])) { ?> checked <?php } ?> /> Keep me signed in </label>
                    </div>
                    <a href="forgot-password.php" class="auth-link text-black">Forgot password?</a>
                  </div>
                  <div class="mb-2">
                    <a href="../HomePage.php" class="btn btn-block btn-facebook auth-form-btn">
                      <i class="icon-social-home mr-2"></i>Back Home </a>
                  </div>
                  
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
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
                    <li class="nav-item mb-2"><a href="../HomePage.php" class="nav-link p-0 text-body-secondary">Home</a></li>
                    <li class="nav-item mb-2"><a href="../AboutPage.php" class="nav-link p-0 text-body-secondary">About Us</a></li>
                    <li class="nav-item mb-2"><a href="../NoticePage.php" class="nav-link p-0 text-body-secondary">News and Updates</a>
                    </li>
                    <li class="nav-item mb-2"><a href="../GalleryPage.php" class="nav-link p-0 text-body-secondary">Gallery</a></li>
                    <li class="nav-item mb-2"><a href="../GalleryPage.php" class="nav-link p-0 text-body-secondary">Blogs</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-3">
                <h5>Important Links</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="../NoticePage.php" class="nav-link p-0 text-body-secondary">Notifications</a>
                    </li>
                    <li class="nav-item mb-2"><a href="../CoursePage.php" class="nav-link p-0 text-body-secondary">Courses</a></li>
                    <li class="nav-item mb-2"><a href="../AdmissionPage.php" class="nav-link p-0 text-body-secondary">Admissions</a></li>
                    <li class="nav-item mb-2"><a href="../ContactPage.php" class="nav-link p-0 text-body-secondary">Branches</a></li>
                    <li class="nav-item mb-2"><a href="../NoticePage.php" class="nav-link p-0 text-body-secondary">Announcement</a></li>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <!-- endinject -->
  </body>
</html>