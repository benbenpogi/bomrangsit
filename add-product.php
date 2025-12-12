<?php

//START SESSION
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

//LOAD PRODUCTS FILE
$productsFile = __DIR__ . '/products.json';
$products = [];
if (file_exists($productsFile)) {
    $products = json_decode(file_get_contents($productsFile), true) ?? [];
}
if (!is_array($products)) $products = [];

//FORM SUBMIT CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $imageName   = "";

    //UPLOAD IMAGE
    if (!empty($_FILES['image']['name'])) {
        if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);

        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/' . $imageName);
    }

    //PRODUCT DATA
    $product = [
        'id'          => uniqid(),
        'user_id'     => $_SESSION['user']['id'],
        'name'        => $name,
        'description' => $description,
        'price'       => $price,
        'image'       => $imageName,
        'category'    => $category
    ];

    //SAVE FILE
    $products[] = $product;
    file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT));

    //REDIRECT
    header("Location: product-list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Add Product</title>
<link rel="stylesheet" href="styles.css?v=5000">
</head>

<body>

<div class="popup-overlay">
<div class="popup-modal">

    <a href="product-list.php" class="close-btn">✕</a>

    <h2>Add Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" placeholder="Product Name" required>

        <textarea name="description" placeholder="Description" required></textarea>

        <input type="number" name="price" step="0.01" placeholder="Price" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Rims/Mags">Rims/Mags</option>
            <option value="Swing Arms">Swing Arms</option>
            <option value="Exhaust">Exhaust</option>
            <option value="Seats">Seats</option>
            <option value="Accessories">Accessories</option>
        </select>

        <p style="margin-top:10px;">Upload Image (optional)</p>
        <input type="file" name="image" accept="image/*">

        <button class="btn-add" type="submit" style="margin-top:15px;">Save Product</button>

    </form>
</div>
</div>

</body>
</html>
