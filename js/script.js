document.getElementById("contactForm").addEventListener("submit", function (e) {
  const form = e.target;
  const firstName = form["firstName"].value.trim();
  const lastName = form["lastName"].value.trim();
  const email = form["email"].value.trim();
  const phone = form["phone"].value.trim();
  const classSelection = form["classSelection"].value;
  const branchSelection = form["branchSelection"].value;

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phonePattern = /^\d{10}$/;

  if (!firstName || !lastName || !email || !phone || !classSelection || !branchSelection) {
      alert("Please fill in all required fields.");
      e.preventDefault();
      return;
  }

  if (!emailPattern.test(email)) {
      alert("Please enter a valid email address.");
      e.preventDefault();
      return;
  }

  if (!phonePattern.test(phone)) {
      alert("Please enter a valid 10-digit phone number.");
      e.preventDefault();
      return;
  }
});

document.getElementById("newsletterForm").addEventListener("submit", function (e) {
  const email = e.target["newsletterEmail"].value.trim();
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!emailPattern.test(email)) {
      alert("Please enter a valid email address to subscribe.");
      e.preventDefault();
  }
});