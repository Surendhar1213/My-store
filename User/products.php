<?php
require('../config/db.php');

if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
  die("Query failed: " . mysqli_error($conn));
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>MyStore - Products</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Premium Product Card Hover Effect */
    .product-card {
      position: relative;
      overflow: hidden;
    }

    .product-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(13, 110, 253, 0.95), rgba(102, 126, 234, 0.95));
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      opacity: 0;
      transition: all 0.4s ease;
      z-index: 5;
    }

    .product-card:hover .product-overlay {
      opacity: 1;
    }

    .view-details-btn {
      background: white;
      color: #0d6efd;
      border: none;
      padding: 15px 35px;
      border-radius: 30px;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transform: translateY(20px);
      opacity: 0;
      transition: all 0.4s ease 0.1s;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      text-decoration: none;
      display: inline-block;
    }

    .product-card:hover .view-details-btn {
      transform: translateY(0);
      opacity: 1;
    }

    .view-details-btn:hover {
      background: #ffd700;
      color: #0d6efd;
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 12px 35px rgba(255, 215, 0, 0.4);
    }

    .overlay-text {
      color: white;
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 20px;
      transform: translateY(20px);
      opacity: 0;
      transition: all 0.4s ease;
    }

    .product-card:hover .overlay-text {
      transform: translateY(0);
      opacity: 1;
    }

    /* Price Badge Enhancement */
    .price {
      background: linear-gradient(135deg, #0d6efd, #667eea);
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      display: inline-block;
      font-weight: 700;
      margin: 10px 0;
      box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
    }

    /* Buy Button Hidden on Hover */
    .buy-btn {
      transition: all 0.3s ease;
    }

    .product-card:hover .buy-btn {
      opacity: 0.3;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="us-nav">
    <div class="us-nav-left">
      <a class="brand" href="index.php">MyStore</a>
      <div class="us-links">
        <a href="index.php">Home</a>
        <a href="aboutus.php">About Us</a>
        <a href="products.php" class="active">Products</a>
        <a href="contactus.php">Contact</a>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero-banner">
    <h1>Explore Our Exclusive Products</h1>
    <p>Find the latest gadgets, laptops, and accessories — all in one place!</p>
  </section>

  <!-- Product Section -->
  <main>
    <section class="product-section">
      <h2>Our Products</h2>

      <div class="filters">
        <button class="filter-btn active" data-cat="all">All</button>
        <button class="filter-btn" data-cat="laptop">Laptops</button>
        <button class="filter-btn" data-cat="mobile">Mobiles</button>
        <button class="filter-btn" data-cat="charger">Chargers</button>
      </div>

      <div id="productGrid" class="product-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $category = strtolower(trim($row['category']));
        ?>

            <div class="product-card" data-cat="<?php echo htmlspecialchars($category); ?>">
              <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
              <h3><?php echo htmlspecialchars($row['name']); ?></h3>
              <p>Top quality <?php echo ucfirst(htmlspecialchars($row['category'])); ?> available now!</p>
              <span class="price">₹<?php echo number_format($row['price']); ?></span>
              <button class="buy-btn">Buy Now</button>

              <!-- Hover Overlay -->
              <div class="product-overlay">
                <p class="overlay-text">View Full Details</p>
                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="view-details-btn">
                  View Details →
                </a>
              </div>
            </div>

        <?php
          }
        } else {
          echo '<p style="text-align: center; width: 100%; padding: 20px;">No products available at the moment.</p>';
        }

        mysqli_free_result($result);
        mysqli_close($conn);
        ?>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="us-footer">
    © <span id="year">2024</span> MyStore. All Rights Reserved.
  </footer>

  <!-- Filter Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const yearElement = document.getElementById('year');
      if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
      }

      const filterButtons = document.querySelectorAll('.filter-btn');
      const productCards = document.querySelectorAll('.product-card');

      filterButtons.forEach(button => {
        button.addEventListener('click', function() {

          const selectedCategory = this.getAttribute('data-cat');

          filterButtons.forEach(btn => btn.classList.remove('active'));
          this.classList.add('active');

          productCards.forEach(card => {
            const cardCategory = card.getAttribute('data-cat');

            if (selectedCategory === 'all') {
              card.style.display = 'block';
            } else {
              if (cardCategory === selectedCategory) {
                card.style.display = 'block';
              } else {
                card.style.display = 'none';
              }
            }
          });
        });
      });

    });
  </script>

  <script src="assets/js/app.js"></script>
</body>

</html>