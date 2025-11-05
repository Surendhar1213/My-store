<?php
session_start();
require('../config/db.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: products.php');
    exit();
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$product_id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM products WHERE id = '$product_id'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: products.php');
    exit();
}

$product = mysqli_fetch_assoc($result);
$specs = !empty($product['specifications']) ? explode("\n", $product['specifications']) : [];
$sub_images = !empty($product['sub_images']) ? explode(',', $product['sub_images']) : [];
$cart_count = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - MyStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f1f3f6;
        }

        /* Cart Icon in Navbar */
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

        .product-details-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            color: #0d6efd;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .back-btn:hover {
            background: #0d6efd;
            color: white;
            transform: translateX(-5px);
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .image-section {
            position: relative;
        }

        .main-image-wrapper {
            width: 100%;
            height: 500px;
            border-radius: 15px;
            overflow: hidden;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            position: relative;
        }

        .main-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
            display: block;
        }

        .main-image:hover {
            transform: scale(1.1);
        }

        .main-video {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
        }

        .zoom-badge {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            backdrop-filter: blur(10px);
        }

        .thumbnail-gallery {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            border: 3px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: #0d6efd;
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        .video-thumbnail {
            position: relative;
            background: #000;
        }

        .video-thumbnail::after {
            content: '▶';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 2rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .video-thumbnail img {
            opacity: 0.7;
        }

        .info-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .product-title {
            font-size: 2rem;
            color: #212529;
            font-weight: 700;
            line-height: 1.3;
        }

        .product-category {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            width: fit-content;
        }

        .price-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #0d6efd;
        }

        .current-price {
            font-size: 2.5rem;
            color: #0d6efd;
            font-weight: 800;
        }

        .price-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .description-section {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }

        .section-title {
            font-size: 1.3rem;
            color: #212529;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #0d6efd, #667eea);
            border-radius: 2px;
        }

        .description-text {
            color: #495057;
            line-height: 1.8;
            font-size: 1rem;
        }

        .specs-section {
            padding: 20px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
        }

        .spec-item {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .spec-item:last-child {
            border-bottom: none;
        }

        .spec-item:hover {
            background: #f8f9fa;
            padding-left: 20px;
        }

        .spec-bullet {
            color: #0d6efd;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 2px;
        }

        .spec-text {
            color: #495057;
            line-height: 1.6;
            flex: 1;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-primary,
        .btn-secondary {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0d6efd, #667eea);
            color: white;
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(13, 110, 253, 0.6);
        }

        .btn-secondary {
            background: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
        }

        .btn-secondary:hover {
            background: #0d6efd;
            color: white;
        }

        .btn-secondary:active {
            transform: scale(0.95);
        }

        /* Success animation */
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .btn-success-animation {
            animation: successPulse 0.3s ease;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            top: 100px;
            right: 30px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(40, 167, 69, 0.4);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            z-index: 10000;
            transform: translateX(400px);
            transition: transform 0.4s ease;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-icon {
            font-size: 2rem;
        }

        @media (max-width: 968px) {
            .product-layout {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            .main-image-wrapper {
                height: 400px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .product-layout {
            animation: fadeIn 0.6s ease;
        }
    </style>
</head>
<body>

    <nav class="us-nav">
        <div class="us-nav-left">
            <a class="brand" href="index.php">MyStore</a>
            <div class="us-links">
                <a href="index.php">Home</a>
                <a href="aboutus.php">About Us</a>
                <a href="products.php">Products</a>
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

    <!-- Toast Notification -->
    <div class="toast" id="cartToast">
        <span class="toast-icon">✅</span>
        <div>
            <div style="font-size: 1.1rem;">Added to Cart!</div>
            <div style="font-size: 0.9rem; opacity: 0.9;">Product added successfully</div>
        </div>
    </div>

    <div class="product-details-container">
        <a href="products.php" class="back-btn">← Back to Products</a>

        <div class="product-layout">
            
            <div class="image-section">
                <div class="main-image-wrapper" id="mainImageWrapper">
                    <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="main-image" 
                         id="mainImage">
                    <video id="mainVideo" class="main-video" controls>
                        <source src="" type="video/mp4" id="videoSource">
                    </video>
                    <div class="zoom-badge" id="zoomBadge">🔍 Hover to zoom</div>
                </div>

                <div class="thumbnail-gallery">
                    <div class="thumbnail active" onclick="showImage('../uploads/<?php echo htmlspecialchars($product['image']); ?>', this)">
                        <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Main View">
                    </div>

                    <?php if (!empty($sub_images) && count($sub_images) > 0): ?>
                        <?php foreach ($sub_images as $sub_img): ?>
                            <?php if (trim($sub_img) != ''): ?>
                                <div class="thumbnail" onclick="showImage('../uploads/<?php echo htmlspecialchars(trim($sub_img)); ?>', this)">
                                    <img src="../uploads/<?php echo htmlspecialchars(trim($sub_img)); ?>" alt="Sub View">
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!empty($product['product_video'])): ?>
                        <div class="thumbnail video-thumbnail" onclick="showVideo('../uploads/<?php echo htmlspecialchars($product['product_video']); ?>', this)">
                            <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Video">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="info-section">
                <span class="product-category"><?php echo ucfirst(htmlspecialchars($product['category'])); ?></span>
                
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="price-section">
                    <div class="price-label">Special Price</div>
                    <div class="current-price">₹<?php echo number_format($product['price']); ?></div>
                </div>

                <?php if (!empty($product['description'])): ?>
                <div class="description-section">
                    <h2 class="section-title">Product Description</h2>
                    <p class="description-text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                <?php endif; ?>

                <?php if (!empty($specs) && count($specs) > 0): ?>
                <div class="specs-section">
                    <h2 class="section-title">Specifications</h2>
                    <?php foreach ($specs as $spec): ?>
                        <?php if (trim($spec) != ''): ?>
                            <div class="spec-item">
                                <span class="spec-bullet">•</span>
                                <span class="spec-text"><?php echo htmlspecialchars(trim($spec)); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="action-buttons">
                    <button class="btn-primary" onclick="buyNow()">🛒 Buy Now</button>
                    <button class="btn-secondary" id="addToCartBtn" onclick="addToCart(<?php echo $product['id']; ?>)">
                        Add to Cart
                    </button>
                </div>
            </div>

        </div>
    </div>

    <footer class="us-footer">
        © <span id="year"></span> MyStore. All Rights Reserved.
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();

        const mainImage = document.getElementById('mainImage');
        const mainVideo = document.getElementById('mainVideo');
        const videoSource = document.getElementById('videoSource');
        const zoomBadge = document.getElementById('zoomBadge');
        const imageWrapper = document.getElementById('mainImageWrapper');

        function showImage(imageSrc, thumbElement) {
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            
            thumbElement.classList.add('active');
            mainVideo.style.display = 'none';
            mainVideo.pause();
            mainImage.style.display = 'block';
            zoomBadge.textContent = '🔍 Hover to zoom';
            
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.src = imageSrc;
                mainImage.style.opacity = '1';
            }, 200);
        }

        function showVideo(videoSrc, thumbElement) {
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            
            thumbElement.classList.add('active');
            mainImage.style.display = 'none';
            mainVideo.style.display = 'block';
            zoomBadge.textContent = '📹 Product Video';
            
            videoSource.src = videoSrc;
            mainVideo.load();
        }

        function showToast() {
            const toast = document.getElementById('cartToast');
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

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

        function addToCart(productId) {
            const btn = document.getElementById('addToCartBtn');
            btn.disabled = true;
            btn.textContent = 'Adding...';
            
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
                    btn.classList.add('btn-success-animation');
                    btn.textContent = '✓ Added!';
                    btn.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
                    
                    showToast();
                    updateCartBadge(data.cart_count);
                    
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.textContent = 'Add to Cart';
                        btn.style.background = '';
                        btn.classList.remove('btn-success-animation');
                    }, 2000);
                } else {
                    alert(data.message || 'Failed to add to cart');
                    btn.disabled = false;
                    btn.textContent = 'Add to Cart';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred');
                btn.disabled = false;
                btn.textContent = 'Add to Cart';
            });
        }

        function buyNow() {
            // Add to cart first, then redirect
            fetch('cart_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&product_id=<?php echo $product['id']; ?>`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'cart.php';
                }
            });
        }

        imageWrapper.addEventListener('mousemove', (e) => {
            if (mainImage.style.display !== 'none') {
                const rect = imageWrapper.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                mainImage.style.transformOrigin = `${x}% ${y}%`;
            }
        });

        imageWrapper.addEventListener('mouseleave', () => {
            mainImage.style.transformOrigin = 'center center';
        });
    </script>

</body>
</html>

<?php mysqli_close($conn); ?>