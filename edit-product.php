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

//PRODUCT ID
$id = $_GET['id'] ?? '';
$index = null;

//FIND PRODUCT
foreach ($products as $i => $p) {
    if (($p['id'] ?? '') === $id && ($p['user_id'] ?? '') === ($_SESSION['user']['id'] ?? '')) {
        $index = $i;
        break;
    }
}
if ($index === null) { echo "Product not found."; exit; }

$product = $products[$index];

//SAVE CHANGES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //UPDATE FIELDS
    $products[$index]['name']        = trim($_POST['name'] ?? '');
    $products[$index]['description'] = trim($_POST['description'] ?? '');
    $products[$index]['price']       = floatval($_POST['price'] ?? 0);
    $products[$index]['category']    = trim($_POST['category'] ?? '');

    //NEW IMAGE UPLOAD
    if (!empty($_FILES['image']['name'])) {

        if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);

        $newImage = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/' . $newImage);

        if (!empty($product['image']) && file_exists(__DIR__ . '/uploads/' . $product['image'])) {
            @unlink(__DIR__ . '/uploads/' . $product['image']);
        }

        $products[$index]['image'] = $newImage;
    }
    //SAVE FILE
    file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT));
    
    //BACK
    header("Location: product-list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Product</title>
<link rel="stylesheet" href="styles.css?v=6000">

</head>

<body>

<div class="popup-overlay">
<div class="popup-modal">

    <a href="product-list.php" class="close-btn">✕</a>

    <h2>Edit Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Rims/Mags"     <?= ($product['category']=='Rims/Mags'?'selected':'') ?>>Rims/Mags</option>
            <option value="Swing Arms"    <?= ($product['category']=='Swing Arms'?'selected':'') ?>>Swing Arms</option>
            <option value="Exhaust"       <?= ($product['category']=='Exhaust'?'selected':'') ?>>Exhaust</option>
            <option value="Seats"         <?= ($product['category']=='Seats'?'selected':'') ?>>Seats</option>
            <option value="Accessories"   <?= ($product['category']=='Accessories'?'selected':'') ?>>Accessories</option>
        </select>

        <p style="margin-top:10px;">Current Image:</p>

        <?php if (!empty($product['image']) && file_exists(__DIR__ . '/uploads/' . $product['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" style="width:200px; border-radius:6px; margin-bottom:8px;">
        <?php else: ?>
            <div style="width:200px; height:120px; background:#f2f2f2; display:flex; align-items:center; justify-content:center;">
                No Image
            </div>
        <?php endif; ?>

        <p>Replace Image (optional)</p>
        <input type="file" name="image" accept="image/*">

        <button class="btn-edit" type="submit" style="margin-top:15px;">Update Product</button>
    </form>

</div>
</div>

</body>
</html>
