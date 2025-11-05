<?php
require('config/db.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = $conn->query("SELECT * FROM products WHERE id='$id'");
    $product = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $specifications = mysqli_real_escape_string($conn, $_POST['specifications']);

    $upload_dir = __DIR__ . '/uploads/';

    // Keep old files by default
    $main_image = $product['image'];
    $sub_images_string = $product['sub_images'];
    $video_file = $product['product_video'];

    // Upload new main image (if provided)
    if (!empty($_FILES['image']['name'])) {
        $new_main_image = time() . '_main_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_main_image)) {
            $main_image = $new_main_image;
        }
    }

    // Upload new sub images (if provided)
    if (!empty($_FILES['sub_images']['name'][0])) {
        $new_sub_images = [];
        foreach ($_FILES['sub_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['sub_images']['name'][$key]) {
                $filename = time() . '_sub_' . $key . '_' . basename($_FILES['sub_images']['name'][$key]);
                if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                    $new_sub_images[] = $filename;
                }
            }
        }
        $sub_images_string = implode(',', $new_sub_images);
    }

    // Upload new video (if provided)
    if (!empty($_FILES['product_video']['name'])) {
        $new_video = time() . '_video_' . basename($_FILES['product_video']['name']);
        if (move_uploaded_file($_FILES['product_video']['tmp_name'], $upload_dir . $new_video)) {
            $video_file = $new_video;
        }
    }

    $sql = "UPDATE products 
            SET name='$name', price='$price', category='$category', description='$description',
                specifications='$specifications', image='$main_image', sub_images='$sub_images_string', 
                product_video='$video_file'
            WHERE id='$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('✅ Product updated successfully!'); window.location.href='home.php?page=products';</script>";
    } else {
        echo "<script>alert('❌ Update failed: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
        }
        img.preview, video.preview {
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .sub-img-container img {
            margin-right: 10px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
        }
        .file-upload-box {
            border: 2px dashed #0d6efd;
            padding: 15px;
            border-radius: 10px;
            background: #f8f9ff;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <h3 class="text-center mb-4" style="color: #0d6efd;">✏️ Edit Product</h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Product Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Price (₹) *</label>
                    <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($product['price']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Category *</label>
                <select name="category" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <option value="laptop" <?= $product['category'] == 'laptop' ? 'selected' : '' ?>>Laptop</option>
                    <option value="mobile" <?= $product['category'] == 'mobile' ? 'selected' : '' ?>>Mobile</option>
                    <option value="charger" <?= $product['category'] == 'charger' ? 'selected' : '' ?>>Charger</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description *</label>
                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Specifications *</label>
                <textarea name="specifications" class="form-control" rows="4" required><?= htmlspecialchars($product['specifications']) ?></textarea>
                <div class="form-text">One per line: Processor: Intel i7 | RAM: 16GB</div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Main Image</label><br>
                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="150" height="150" class="preview mb-2"><br>
                <div class="file-upload-box">
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Leave empty to keep current image</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Sub Images (Max 4)</label><br>
                <div class="sub-img-container mb-2">
                    <?php
                    $subImgs = !empty($product['sub_images']) ? explode(',', $product['sub_images']) : [];
                    if (!empty($subImgs)) {
                        foreach ($subImgs as $img) {
                            if (trim($img) != '') {
                                echo "<img src='uploads/" . htmlspecialchars(trim($img)) . "' width='100' height='100' class='preview'>";
                            }
                        }
                    } else {
                        echo "<p class='text-muted'>No sub images uploaded yet</p>";
                    }
                    ?>
                </div>
                <div class="file-upload-box">
                    <input type="file" name="sub_images[]" multiple class="form-control" id="sub_images">
                    <small class="text-muted">Leave empty to keep current images</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Product Video (MP4)</label><br>
                <?php if (!empty($product['product_video'])): ?>
                    <video src="uploads/<?= htmlspecialchars($product['product_video']) ?>" width="300" height="200" controls class="preview mb-2"></video><br>
                    <small class="text-success">✅ Video uploaded</small><br>
                <?php else: ?>
                    <p class="text-muted">No video uploaded yet</p>
                <?php endif; ?>
                <div class="file-upload-box mt-2">
                    <input type="file" name="product_video" accept="video/mp4" class="form-control" id="product_video">
                    <small class="text-muted">Max 50MB | Leave empty to keep current</small>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" name="update" class="btn btn-success btn-lg px-5">💾 Update Product</button>
                <a href="home.php?page=products" class="btn btn-secondary btn-lg px-5">⬅️ Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Limit sub images
    document.getElementById('sub_images').onchange = function() {
        if (this.files.length > 4) {
            alert('⚠️ Maximum 4 sub images allowed!');
            this.value = '';
        }
    };

    // Video size check
    document.getElementById('product_video').onchange = function() {
        if (this.files[0] && this.files[0].size > 50 * 1024 * 1024) {
            alert('⚠️ Video must be less than 50MB!');
            this.value = '';
        }
    };
</script>

</body>
</html>