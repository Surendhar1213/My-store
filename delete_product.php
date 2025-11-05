<?php
require('config/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete product from DB
    $delete = "DELETE FROM products WHERE id='$id'";
    if ($conn->query($delete)) {
        echo "<script>alert('🗑️ Product deleted successfully!'); window.location.href='home.php?page=products';</script>";
    } else {
        echo "<script>alert('❌ Delete failed: " . $conn->error . "');</script>";
    }
} else {
    echo "<script>alert('⚠️ Invalid Request!'); window.location.href='home.php?page=products';</script>";
}
