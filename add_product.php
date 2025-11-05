<?php
require('config/db.php');

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $specifications = mysqli_real_escape_string($conn, $_POST['specifications']);

    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $main_image = '';
    $sub_images_array = [];
    $video_file = '';

    // MAIN IMAGE UPLOAD
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $file_name = time() . '_main_' . basename($image);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($tmp_name, $target_file)) {
            $main_image = $file_name;
        } else {
            echo "<script>alert('⚠️ Main image upload failed!'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('⚠️ Please select a main image!'); window.history.back();</script>";
        exit;
    }

    // SUB-IMAGES UPLOAD (Multiple files)
    if (isset($_FILES['sub_images']) && !empty($_FILES['sub_images']['name'][0])) {
        $file_count = count($_FILES['sub_images']['name']);

        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['sub_images']['error'][$i] == 0) {
                $sub_image_name = $_FILES['sub_images']['name'][$i];
                $sub_tmp_name = $_FILES['sub_images']['tmp_name'][$i];
                $sub_file_name = time() . '_sub_' . $i . '_' . basename($sub_image_name);
                $sub_target_file = $upload_dir . $sub_file_name;

                if (move_uploaded_file($sub_tmp_name, $sub_target_file)) {
                    $sub_images_array[] = $sub_file_name;
                }
            }
        }
    }

    // VIDEO UPLOAD
    if (isset($_FILES['product_video']) && $_FILES['product_video']['error'] == 0) {
        $video_name = $_FILES['product_video']['name'];
        $video_tmp = $_FILES['product_video']['tmp_name'];
        $video_file_name = time() . '_video_' . basename($video_name);
        $video_target = $upload_dir . $video_file_name;

        if (move_uploaded_file($video_tmp, $video_target)) {
            $video_file = $video_file_name;
        }
    }

    // Convert arrays to strings
    $sub_images_string = implode(',', $sub_images_array);

    // INSERT INTO DATABASE
    $sql = "INSERT INTO products (name, price, image, sub_images, product_video, category, description, specifications) 
            VALUES ('$name', '$price', '$main_image', '$sub_images_string', '$video_file', '$category', '$description', '$specifications')";

    if ($conn->query($sql)) {
        $count = count($sub_images_array);
        $videoMsg = !empty($video_file) ? " + 1 video" : "";
        echo "<script>alert('✅ Product added with $count sub-images$videoMsg!'); window.location.href='home.php?page=products';</script>";
    } else {
        echo "<script>alert('❌ DB Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #667eea;
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 15px rgba(102, 126, 234, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            color: #764ba2;
        }

        .hint {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }

        .image-upload-box, .video-upload-box {
            border: 3px dashed #667eea;
            padding: 20px;
            border-radius: 10px;
            background: #f8f9ff;
            text-align: center;
        }

        .highlight-box {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #ffc107;
            margin-bottom: 20px;
        }

        .highlight-box strong {
            color: #d63031;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <a href="home.php?page=products" class="back-link">← Back to Dashboard</a>

        <h2>Add New Product</h2>

        <div class="highlight-box">
            <strong>📸 Multi-Media Upload:</strong> Images + Video support enabled!
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" required placeholder="Enter product name">
            </div>

            <div class="form-group">
                <label for="price">Price (₹) *</label>
                <input type="number" id="price" name="price" required placeholder="Enter price">
            </div>

            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="laptop">Laptop</option>
                    <option value="mobile">Mobile</option>
                    <option value="charger">Charger</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required placeholder="Enter product description"></textarea>
                <p class="hint">Example: High performance laptop with 16GB RAM, 512GB SSD</p>
            </div>

            <div class="form-group">
                <label for="specifications">Specifications *</label>
                <textarea id="specifications" name="specifications" required placeholder="Enter specs (one per line)"></textarea>
                <p class="hint">Example:<br>Processor: Intel i7<br>RAM: 16GB<br>Storage: 512GB SSD</p>
            </div>

            <div class="form-group">
                <label for="image">Main Image *</label>
                <div class="image-upload-box">
                    <input type="file" id="image" name="image" accept="image/*" required>
                    <p class="hint">📷 Main product image</p>
                </div>
            </div>

            <div class="form-group">
                <label for="sub_images">Sub Images (Max 4)</label>
                <div class="image-upload-box">
                    <input type="file" id="sub_images" name="sub_images[]" accept="image/*" multiple>
                    <p class="hint">🖼️ Hold Ctrl/Cmd to select multiple</p>
                </div>
            </div>

            <div class="form-group">
                <label for="product_video">Product Video (Optional - MP4)</label>
                <div class="video-upload-box">
                    <input type="file" id="product_video" name="product_video" accept="video/mp4">
                    <p class="hint">📹 Upload MP4 video (Max 50MB)</p>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-submit">➕ Add Product</button>
        </form>
    </div>

    <script>
        // Limit sub images to 4
        document.getElementById('sub_images').onchange = function() {
            if (this.files.length > 4) {
                alert('⚠️ Maximum 4 sub images allowed!');
                this.value = '';
            }
        };

        // Video size check (50MB)
        document.getElementById('product_video').onchange = function() {
            if (this.files[0] && this.files[0].size > 50 * 1024 * 1024) {
                alert('⚠️ Video must be less than 50MB!');
                this.value = '';
            }
        };
    </script>
</body>
</html>