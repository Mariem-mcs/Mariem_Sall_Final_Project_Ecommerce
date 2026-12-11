<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/productController.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../views/admin/products.php');
}

// Sanitizing the inputs:
$name = trim(strip_tags($_POST['name']));
$category_id = (int)$_POST['category_id'];
$price = (float)$_POST['price'];
$stock = (int)$_POST['stock'];
$desc = trim(strip_tags($_POST['description']));
$fabric = trim(strip_tags($_POST['fabric']));
$size = trim(strip_tags($_POST['size']));

if (empty($name) || empty($category_id) || $price <= 0 || empty($desc) || empty($fabric) || empty($size)) {
    $_SESSION['error'] = 'Please fill all fields correctly.';
    redirect('../views/admin/products.php');
}

$image_filename = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    
    // 1. Checking the size
    if ($_FILES['image']['size'] > 10000000) {
        $_SESSION['error'] = 'Error: Your image is too large. It must be under 10MB.';
        redirect('../views/admin/products.php');
    }

    // 2. Checking the format:
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($_FILES['image']['type'], $allowed_types)) {
        $_SESSION['error'] = 'Invalid image format. Please upload JPG, PNG, or WEBP.';
        redirect('../views/admin/products.php');
    }
    
    // 3. Sanitizing the filename to remove spaces and weird characters:
    $clean_name = preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['image']['name']));
    $image_filename = uniqid() . '_' . $clean_name;
    
    // 4. Defining the target directory:
    $target_dir = __DIR__ . '/../images/products/';
    
    // Creating the folder if it accidentally got deleted:
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_path = $target_dir . $image_filename;
    
    // 5. For moving the file and showing the exact error if it fails:
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        echo "<div style='padding:20px; font-family:sans-serif;'>";
        echo "<h2 style='color:red;'>UPLOAD FAILED - SERVER ERROR</h2>";
        echo "<p><strong>Target Path:</strong> " . $target_path . "</p>";
        echo "<p><strong>Folder Writable?:</strong> " . (is_writable($target_dir) ? 'YES' : 'NO - This is the problem!') . "</p>";
        echo "<p><strong>Temp File Exists?:</strong> " . (file_exists($_FILES['image']['tmp_name']) ? 'YES' : 'NO') . "</p>";
        echo "<p>Please take a screenshot of this message and send it to your developer (me).</p>";
        echo "</div>";
        die();
    }
} else {
    $_SESSION['error'] = 'Please select an image.';
    redirect('../views/admin/products.php');
}

// Saving to the database:
$controller = new productController();
if ($controller->addProduct($category_id, $name, $desc, $price, $image_filename, $stock, $fabric, $size)) {
    $_SESSION['success'] = 'Product added successfully!';
} else {
    $_SESSION['error'] = 'Failed to add product to database.';
}

redirect('../views/admin/products.php');
?>