<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>About Us - MyStore</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <!-- NAV -->
  <nav class="us-nav">
    <div class="us-nav-left">
      <a class="brand" href="index.php">MyStore</a>
      <div class="us-links">
        <a href="index.php">Home</a>
        <a href="aboutus.php" class="active">About Us</a>
        <a href="products.php">Products</a>
        <a href="contactus.php">Contact</a>
      </div>
    </div>
    <div class="us-nav-right">
      <img class="user-icon" src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
    </div>
  </nav>

  <!-- MAIN ABOUT SECTION -->
  <main class="about-container">
    <section class="about-hero">
      <div class="about-text">
        <h1>About <span>MyStore</span></h1>
        <p>
          Welcome to <strong>MyStore</strong> — your trusted destination for premium
          <b>Laptops, Mobiles, and Accessories</b>. We deliver top-notch gadgets with unbeatable prices and
          quality service. From high-performance laptops to smart mobile devices, we aim to bring technology closer to you.
        </p>
      </div>
      <div class="about-image">
        <img src="assets/images/Mi_mobile_4.jpg" alt="About MyStore">
      </div>
    </section>

    <section class="about-stats">
      <div class="stat">
        <h2>10K+</h2>
        <p>Happy Customers</p>
      </div>
      <div class="stat">
        <h2>500+</h2>
        <p>Products Available</p>
      </div>
      <div class="stat">
        <h2>24/7</h2>
        <p>Customer Support</p>
      </div>
    </section>

    <section class="about-why">
      <h2>Why Choose Us</h2>
      <div class="why-grid">
        <div class="why-card">
          <img src="https://cdn-icons-png.flaticon.com/512/411/411763.png" alt="Quality">
          <h3>Quality Products</h3>
          <p>We handpick every product ensuring premium quality, durability, and top performance.</p>
        </div>
        <div class="why-card">
          <img src="https://cdn-icons-png.flaticon.com/512/2942/2942910.png" alt="Fast Delivery">
          <h3>Fast Delivery</h3>
          <p>Our strong logistics ensure you receive your order quickly and safely at your doorstep.</p>
        </div>
        <div class="why-card">
          <img src="https://cdn-icons-png.flaticon.com/512/3050/3050525.png" alt="Support">
          <h3>24/7 Support</h3>
          <p>We value your trust — our team is always ready to assist you anytime, anywhere.</p>
        </div>
      </div>
    </section>

    <section class="about-mission">
      <h2>Our Mission</h2>
      <p>
        To empower every individual with access to cutting-edge technology at fair prices.
        MyStore aims to make online shopping simple, secure, and satisfying for everyone.
      </p>
    </section>
  </main>

  <footer class="us-footer">© <span id="year"></span> MyStore</footer>

  <script>
    document.getElementById('year').innerText = new Date().getFullYear();
  </script>
</body>

</html>