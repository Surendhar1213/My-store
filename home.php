<?php
session_start();
require('config/db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$userQuery = "SELECT * FROM users";
$userResult = $conn->query($userQuery);

$productQuery = "SELECT * FROM products";
$productResult = $conn->query($productQuery);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - MyStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            overflow-x: hidden;
        }

        .container-fluid {
            display: flex;
            padding: 0;
        }

        /* Premium Sidebar with Glassmorphism */
        .sidebar {
            width: 260px;
            background: rgba(13, 110, 253, 0.95);
            backdrop-filter: blur(10px);
            color: #fff;
            min-height: 100vh;
            padding: 30px 20px;
            position: fixed;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.18);
        }

        .sidebar h2 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(45deg, #fff, #a8d0ff);
            background-clip: text;
            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;
        }

        .user-welcome {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .user-welcome p {
            margin: 0;
            font-size: 0.95rem;
        }

        .sidebar button {
            width: 100%;
            margin-bottom: 12px;
            padding: 14px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .sidebar button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .sidebar button:hover::before {
            left: 100%;
        }

        .sidebar button:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        /* Main Content Area */
        .main {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
            min-height: 100vh;
        }

        /* Premium Hero Section for Dashboard Home */
        .dashboard-home {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Image Slider Section */
        .slider-wrap {
            position: relative;
            width: 100%;
            overflow: hidden;
            margin-bottom: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 60px rgba(0, 0, 0, 0.3);
        }

        .slider {
            display: flex;
            transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1);
        }

        .slide {
            min-width: 100%;
            height: 450px;
            position: relative;
        }

        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.3), rgba(118, 75, 162, 0.3));
            z-index: 1;
        }

        .slide img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.9), rgba(118, 75, 162, 0.9));
            color: white;
            border: none;
            font-size: 2rem;
            padding: 15px 20px;
            cursor: pointer;
            border-radius: 50%;
            transition: all 0.4s ease;
            z-index: 10;
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.4);
        }

        #prev {
            left: 20px;
        }

        #next {
            right: 20px;
        }

        .slider-btn:hover {
            transform: translateY(-50%) scale(1.15);
            box-shadow: 0 12px 35px rgba(13, 110, 253, 0.6);
        }

        /* Features Section */
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 50px 20px;
            flex-wrap: wrap;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            width: 300px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(13, 110, 253, 0.2), transparent);
            transition: left 0.6s;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 15px 50px rgba(13, 110, 253, 0.4);
        }

        .feature-card img {
            width: 80px;
            margin-bottom: 20px;
        }

        .feature-card h4 {
            color: #0d6efd;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .feature-card p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Popup Styles */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: auto;
        }

        .popup-content {
            background: #fff;
            width: 100%;
            max-width: 600px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
            max-height: 90vh;
            overflow-y: auto;
        }

        .image-upload-box,
        .video-upload-box {
            border: 2px dashed #0d6efd;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9ff;
            text-align: center;
        }

        .hint {
            font-size: 0.85rem;
            color: #666;
            margin-top: 6px;
        }

        body.modal-open {
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <!-- Premium Sidebar -->
        <div class="sidebar">
            <h2>🛍️ Dashboard</h2>
            <div class="user-welcome">
                <p>👋 Welcome</p>
                <p><b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
            </div>
            <button onclick="window.location.href='home.php'">🏠 Home</button>
            <button onclick="window.location.href='home.php?page=users'">👥 Total Users</button>
            <button onclick="window.location.href='home.php?page=products'">🛒 View Products</button>
            <button onclick="window.location.href='add_product.php'" id="openPopupBtn">➕ Add Product</button>
            <button onclick="window.location.href='logout.php'">🚪 Logout</button>
            <button onclick="window.location.href='orders.php'">📦 Orders</button>
        </div>

        <!-- Main Content -->
        <div class="main">

            <?php if (isset($_GET['page']) && $_GET['page'] == 'users') : ?>
                <h3 class="mb-4">👥 Total Registered Users</h3>
                <table class="table table-striped table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Username</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $userResult->fetch_assoc()) : ?>
                            <tr>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['mobile']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['password']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif (isset($_GET['page']) && $_GET['page'] == 'products') : ?>
                <h3>🛒 Product List</h3>
                <div class="container mt-4">
                    <div class="row">
                        <?php while ($p = $productResult->fetch_assoc()) : ?>
                            <div class="col-md-4 mb-4">
                                <div class="card shadow-sm">
                                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" class="card-img-top" alt="Product" height="200" style="object-fit:cover;">
                                    <div class="card-body text-center">
                                        <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                                        <p class="card-text">₹<?= htmlspecialchars($p['price']) ?></p>
                                        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">🗑️ Delete</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

            <?php else : ?>
                <div class="dashboard-home">
                    <!-- Premium Image Slider -->
                    <div class="slider-wrap">
                        <div class="slider" id="slider">
                            <div class="slide"><img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=1200" alt="Laptop"></div>
                            <div class="slide"><img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1200" alt="Mobile"></div>
                            <div class="slide"><img src="https://images.unsplash.com/photo-1591290619762-0ccf91b0dd82?w=1200" alt="Charger"></div>
                        </div>
                        <button class="slider-btn" id="prev">‹</button>
                        <button class="slider-btn" id="next">›</button>
                    </div>

                    <!-- Features Cards -->
                    <div class="features">
                        <div class="feature-card">
                            <img src="https://cdn-icons-png.flaticon.com/512/869/869636.png" alt="Users">
                            <h4>Manage Users</h4>
                            <p>View, edit, and organize all registered users in one place.</p>
                        </div>
                        <div class="feature-card">
                            <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" alt="Products">
                            <h4>Track Products</h4>
                            <p>Monitor your product stock, pricing, and images effortlessly.</p>
                        </div>
                        <div class="feature-card">
                            <img src="https://cdn-icons-png.flaticon.com/512/2620/2620370.png" alt="Reports">
                            <h4>View Reports</h4>
                            <p>Get insights and analytics to boost your business performance.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- Add Product Popup -->
    <div id="popup" class="popup">
        <form class="popup-content" action="add_product.php" method="POST" enctype="multipart/form-data">
            <h3 class="text-center mb-4">➕ Add New Product</h3>

            <div class="mb-3">
                <label class="form-label">Product Name *</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹) *</label>
                <input type="number" class="form-control" name="price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="laptop">Laptop</option>
                    <option value="mobile">Mobile</option>
                    <option value="charger">Charger</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Specifications *</label>
                <textarea name="specifications" class="form-control" required placeholder="One per line"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Main Image *</label>
                <div class="image-upload-box">
                    <input type="file" name="image" accept="image/*" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Sub Images (Max 4)</label>
                <div class="image-upload-box">
                    <input type="file" name="sub_images[]" accept="image/*" multiple id="sub_images">
                    <p class="hint">Hold Ctrl to select multiple</p>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Video (Optional - MP4)</label>
                <div class="video-upload-box">
                    <input type="file" name="product_video" accept="video/mp4" id="product_video">
                    <p class="hint">📹 Upload MP4 video (Max 50MB)</p>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" name="submit" class="btn btn-success">✅ Add Product</button>
                <button type="button" class="btn btn-secondary" id="closePopupBtn">❌ Close</button>
            </div>
        </form>
    </div>

    <script>
        // Slider
        const slider = document.getElementById('slider');
        const slides = document.querySelectorAll('.slide');
        let currentIndex = 0;

        document.getElementById('next').onclick = () => {
            currentIndex = (currentIndex + 1) % slides.length;
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        };

        document.getElementById('prev').onclick = () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        };

        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        }, 4000);

        // Popup
        const popup = document.getElementById('popup');
        document.getElementById('openPopupBtn').onclick = () => {
            popup.style.display = 'flex';
            document.body.classList.add('modal-open');
        };

        document.getElementById('closePopupBtn').onclick = () => {
            popup.style.display = 'none';
            document.body.classList.remove('modal-open');
        };

        popup.onclick = (e) => {
            if (e.target === popup) {
                popup.style.display = 'none';
                document.body.classList.remove('modal-open');
            }
        };

        // Limit sub images
        document.getElementById('sub_images').onchange = function() {
            if (this.files.length > 4) {
                alert('Max 4 sub images allowed!');
                this.value = '';
            }
        };

        // Video size check (50MB)
        document.getElementById('product_video').onchange = function() {
            if (this.files[0] && this.files[0].size > 50 * 1024 * 1024) {
                alert('Video must be less than 50MB!');
                this.value = '';
            }
        };
    </script>

</body>

</html>