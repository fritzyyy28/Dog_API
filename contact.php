<?php
// Contact form processing script
// Handles form submission and email sending

// Initialize message variables
$success_msg = '';
$error_msg = '';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and get form data
    $name = htmlspecialchars(trim($_POST["name"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $message = htmlspecialchars(trim($_POST["message"] ?? ''));

    // Basic validation - check if all fields are filled
    if (!empty($name) && !empty($email) && !empty($message)) {

        // Email configuration (replace with your actual email)
        $to = "your-email@example.com";
        $subject = "New Contact Form Submission from $name";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email";

        // Attempt to send email
        if (mail($to, $subject, $body, $headers)) {
            $success_msg = "Thank you, $name! Your message has been sent successfully.";
        } else {
            $error_msg = "Sorry, something went wrong. Please try again later.";
        }

    } else {
        // Error message if any field is empty
        $error_msg = "Please fill out all fields before submitting.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact | HTTP Dog Gallery</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <?php include 'navbar.php'; ?>

  <section class="content">
    <div class="card contact-card">
      <h1>Contact Us 📬</h1>
      <p>Have suggestions or feedback? Send us a message!</p>

      <!-- Display success or error messages -->
      <?php if (!empty($success_msg)) echo "<p class='success'>$success_msg</p>"; ?>
      <?php if (!empty($error_msg)) echo "<p class='error'>$error_msg</p>"; ?>

      <!-- Contact form -->
      <form method="POST" class="contact-form">
        <input type="text" name="name" placeholder="Your name" required>
        <input type="email" name="email" placeholder="Your email" required>
        <textarea name="message" placeholder="Your message..." required></textarea>

        <!-- Google reCAPTCHA for spam protection -->
        <div class="g-recaptcha" data-sitekey="6Ld1YPgrAAAAAK6iUqptZ9LBcAbb-BARKoZNDuZa"></div>

        <button type="submit">Send Message</button>
      </form>

      <!-- Social media links section -->
      <div class="social-links">
        <h2>Follow Us</h2>
        <div class="icons">
          <a href="https://facebook.com" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://instagram.com" target="_blank" class="instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://twitter.com" target="_blank" class="twitter"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 HTTP Dog Gallery</p>
  </footer>

  <!-- Google reCAPTCHA API -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>