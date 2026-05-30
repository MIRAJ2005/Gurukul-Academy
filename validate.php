<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $firstName = trim($_POST["firstName"]);
    $lastName = trim($_POST["lastName"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $class = $_POST["classSelection"];
    $branch = $_POST["branchSelection"];
    $message = trim($_POST["message"]);

    $errors = [];

    // Validate First Name
    if (empty($firstName)) {
        $errors[] = "First Name is required.";
    }

    // Validate Last Name
    if (empty($lastName)) {
        $errors[] = "Last Name is required.";
    }

    // Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    // Validate Phone
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone Number must be 10 digits.";
    }

    // Validate Class Selection
    if (empty($class)) {
        $errors[] = "Please select a class.";
    }

    // Validate Branch Selection
    if (empty($branch)) {
        $errors[] = "Please select a branch.";
    }

    if (count($errors) > 0) {
        echo "<h4 style='color: red;'>Please fix the following errors:</h4><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    } else {
        echo "<h4 style='color: green;'>Form submitted successfully!</h4>";
        // You can now proceed to store this data in a database or send an email
    }
}
?>
