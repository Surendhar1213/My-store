<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>MyStore - Contact Us</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/css/js/app.js"></script>

</head>

<body>

  <!-- NAVBAR -->
  <nav class="us-nav">
    <div class="us-nav-left">
      <a class="brand" href="index.php">MyStore</a>
      <div class="us-links">
        <a href="index.php">Home</a>
        <a href="aboutus.php">About Us</a>
        <a href="products.php">Products</a>
        <a href="contactus.php" class="active">Contact</a>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="contact-hero">
    <h1>We’d Love to Hear From You!</h1>
    <p>Have any questions, feedback, or partnership inquiries? Let’s connect.</p>
  </section>

  <!-- CONTACT FORM SECTION -->
  <main class="contact-page">
    <div class="contact-container">
      <div class="contact-info">
        <h2>Contact Information</h2>
        <p><strong>Email:</strong> support@mystore.com</p>
        <p><strong>Phone:</strong> +91 98765 43210</p>
        <p><strong>Address:</strong> 45, Tech Park Road, Chennai - 600028</p>
        <div class="social-links">
          <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="fb"></a>
          <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="insta"></a>
          <a href="#"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="twitter"></a>
        </div>
      </div>

      <form id="contactForm" class="contact-form">
        <h2>Send us a Message</h2>
        <input type="text" id="name" placeholder="Your Name" required />
        <input type="email" id="email" placeholder="Your Email" required />
        <textarea id="message" placeholder="Your Message" required></textarea>
        <button type="submit" class="btn-submit">Send Message</button>
        <p id="contactMsg" class="contact-msg"></p>
      </form>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="us-footer">
    © <span id="year"></span> MyStore. All Rights Reserved.
  </footer>

  <script>
    document.getElementById('year').innerText = new Date().getFullYear();

    // Simple contact form handler (frontend only demo)
    document.getElementById('contactForm').addEventListener('submit', function(e) {
      e.preventDefault();
      document.getElementById('contactMsg').innerText = "✅ Message sent successfully!";
      this.reset();
    });
  </script>

</body>

</html>