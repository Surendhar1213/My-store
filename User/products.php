<?php
session_start();
require('../config/db.php');

if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_count = array_sum($_SESSION['cart']);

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
    /* Cart Icon Styling */
    .cart-nav-link {
      position: relative;
      display: inline-flex !important;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, #0d6efd, #667eea);
      color: white !important;
      padding: 8px 20px;
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .cart-nav-link:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
    }

    .cart-badge {
      position: absolute;
      top: -8px;
      right: -8px;
      background: #ff5252;
      color: white;
      border-radius: 50%;
      width: 22px;
      height: 22px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(255, 82, 82, 0.5);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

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

    /* Quick Add to Cart Button */
    .quick-cart-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: white;
      color: #0d6efd;
      border: 2px solid #0d6efd;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
      box-shadow: 0 3px 15px rgba(0,0,0,0.2);
    }

    .quick-cart-btn:hover {
      background: #0d6efd;
      color: white;
      transform: scale(1.1) rotate(15deg);
    }

    .quick-cart-btn:active {
      transform: scale(0.95);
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
        <a href="cart.php" class="cart-nav-link">
          🛒 Cart
          <?php if ($cart_count > 0): ?>
            <span class="cart-badge" id="cartBadge"><?php echo $cart_count; ?></span>
          <?php endif; ?>
        </a>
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
              <!-- Quick Add to Cart Button -->
              <button class="quick-cart-btn" onclick="quickAddToCart(event, <?php echo $row['id']; ?>)" title="Add to Cart">
                🛒
              </button>

              <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
              <h3><?php echo htmlspecialchars($row['name']); ?></h3>
              <p>Top quality <?php echo ucfirst(htmlspecialchars($row['category'])); ?> available now!</p>
              <span class="price">₹<?php echo number_format($row['price']); ?></span>
              <button class="buy-btn" onclick="buyNow(<?php echo $row['id']; ?>)">Buy Now</button>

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

    function updateCartBadge(count) {
      const badge = document.getElementById('cartBadge');
      if (count > 0) {
        if (badge) {
          badge.textContent = count;
        } else {
          const cartLink = document.querySelector('.cart-nav-link');
          const newBadge = document.createElement('span');
          newBadge.className = 'cart-badge';
          newBadge.id = 'cartBadge';
          newBadge.textContent = count;
          cartLink.appendChild(newBadge);
        }
      }
    }

    function quickAddToCart(event, productId) {
      event.stopPropagation();
      event.preventDefault();
      
      const btn = event.currentTarget;
      const originalContent = btn.innerHTML;
      btn.innerHTML = '✓';
      btn.style.background = '#28a745';
      btn.style.borderColor = '#28a745';
      btn.style.color = 'white';
      
      fetch('cart_handler.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          updateCartBadge(data.cart_count);
          
          setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.style.background = '';
            btn.style.borderColor = '';
            btn.style.color = '';
          }, 1500);
        } else {
          alert(data.message || 'Failed to add to cart');
          btn.innerHTML = originalContent;
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
        btn.innerHTML = originalContent;
      });
    }

    function buyNow(productId) {
      fetch('cart_handler.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          window.location.href = 'cart.php';
        }
      });
    }
  </script>

  <script src="assets/js/app.js"></script>
</body>

</html>