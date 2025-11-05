<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>MyStore - Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- NAV -->
  <nav class="us-nav">
    <div class="us-nav-left">
      <a class="brand" href="index.php">MyStore</a>
      <div class="us-links">
        <a href="index.php" class="active">Home</a>
        <a href="aboutus.php">About Us</a>
        <a href="products.php">Products</a>
        <a href="contactus.php">Contact</a>
      </div>
    </div>
    <div class="us-nav-right">
      <img class="user-icon" src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="user">
    </div>
  </nav>

  <!-- SLIDER -->
  <main>
    <section class="slider-wrap">
      <div id="slider" class="slider">
        <div class="slide"><img src="assets/images/acr_laptop-04.jpg" alt="Slide 1"></div>
        <div class="slide"><img src="assets/images/mac_laptop-02.jpg" alt="Slide 2"></div>
        <div class="slide"><img src="assets/images/Mi_mobile_3.jpg" alt="Slide 3"></div>
        <div class="slide"><img src="assets/images/Mi_mobile_4.jpg" alt="Slide 4"></div>
      </div>
      <button id="prev" class="slider-btn">‹</button>
      <button id="next" class="slider-btn">›</button>
    </section>

    <section class="features">
      <div class="feature">⚡ Fast Management</div>
      <div class="feature">💼 Professional UI</div>
      <div class="feature">📱 Fully Responsive</div>
    </section>
  </main>

  <footer class="us-footer">© <span id="year"></span> MyStore</footer>

  <script src="assets/css/js/app.js"></script>
  <script>
    document.getElementById('year').innerText = new Date().getFullYear();
  </script>
</body>
</html>
