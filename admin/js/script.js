document.addEventListener("DOMContentLoaded", function() {
    // Get the form element by its ID
    const admissionForm = document.getElementById("admissionForm");
  
    // Select the buttons using their classes
    const submitButton = document.querySelector(".btn-success");
    const resetButton = document.querySelector(".btn-danger");
  
    // Get references for student's email, phone, and pincode fields
    // (Assuming the first email and phone inputs in the form are for the student,
    // and the pincode field has a unique placeholder.)
    const studentEmail = admissionForm.querySelector("input[type='email']");
    const studentPhone = admissionForm.querySelector("input[type='tel']");
    const studentPincode = admissionForm.querySelector("input[placeholder='Enter Pincode']");
  
    // Regular expressions for validation
    const emailRegex = /^\S+@\S+\.\S+$/;
    const phoneRegex = /^\d{10}$/;
    const pincodeRegex = /^\d{6}$/;
  
    // Event listener for form submission
    submitButton.addEventListener("click", function(event) {
      event.preventDefault(); // Prevent default anchor behavior
  
      // First, use the browser's built-in validation
      if (!admissionForm.checkValidity()) {
        admissionForm.reportValidity();
        return;
      }
  
      // Custom validation for email
      if (!emailRegex.test(studentEmail.value.trim())) {
        alert("Please enter a valid email address.");
        studentEmail.focus();
        return;
      }
  
      // Custom validation for phone number
      if (!phoneRegex.test(studentPhone.value.trim())) {
        alert("Please enter a valid 10-digit phone number.");
        studentPhone.focus();
        return;
      }
  
      // Custom validation for pincode
      if (!pincodeRegex.test(studentPincode.value.trim())) {
        alert("Please enter a valid 6-digit pincode.");
        studentPincode.focus();
        return;
      }
  
      // Optional: If you need to collect form data, you can do so here
      // const formData = new FormData(admissionForm);
      // console.log("Form Data:", Object.fromEntries(formData));
  
      // If all validations pass, display a success message and reset the form
      alert("Your application has been submitted successfully!");
      admissionForm.reset();
    });
  
    // Event listener for form reset
    resetButton.addEventListener("click", function(event) {
      event.preventDefault(); // Prevent default anchor behavior
      admissionForm.reset();
    });
  });
  

  document.addEventListener("DOMContentLoaded", function () {
    // Form submission event
    document.querySelector("#contactForm").addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission

        // Get form values
        const firstName = document.querySelector('input[name="firstName"]').value.trim();
        const lastName = document.querySelector('input[name="lastName"]').value.trim();
        const email = document.querySelector('input[name="email"]').value.trim();
        const phone = document.querySelector('input[name="phone"]').value.trim();
        const classSelection = document.querySelector('select[name="classSelection"]').value;
        const branchSelection = document.querySelector('select[name="branchSelection"]').value;
        const message = document.querySelector('textarea[name="message"]').value.trim();

        // Validate form fields
        if (!firstName || !lastName || !email || !phone || classSelection === "Select Class" || branchSelection === "Select Branch") {
            alert("Please fill out all fields correctly.");
            return;
        }

        // Simulating form submission success
        alert(`Request submitted successfully!\n\nName: ${firstName} ${lastName}\nEmail: ${email}\nPhone: ${phone}\nClass: ${classSelection}\nBranch: ${branchSelection}\nMessage: ${message}`);

        // Clear form after submission
        document.querySelector("#contactForm").reset();
    });

    // Dynamic email validation
    document.querySelector('input[name="email"]').addEventListener("input", function () {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(this.value)) {
            this.classList.add("is-invalid");
        } else {
            this.classList.remove("is-invalid");
        }
    });

    // Dynamic phone validation (only numbers, 10 digits)
    document.querySelector('input[name="phone"]').addEventListener("input", function () {
        const phonePattern = /^[0-9]{10}$/;
        if (!phonePattern.test(this.value)) {
            this.classList.add("is-invalid");
        } else {
            this.classList.remove("is-invalid");
        }
    });


    // Newsletter subscription event
    document.querySelector(".btn-primary[type='button']").addEventListener("click", function () {
        const emailInput = document.querySelector('.d-flex input[type="text"]').value.trim();
        if (emailInput === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput)) {
            alert("Please enter a valid email to subscribe.");
        } else {
            alert("Subscription successful! Thank you.");
            document.querySelector('.d-flex input[type="text"]').value = "";
        }
    });
});
