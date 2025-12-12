<?php

//START SESSION
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$user = $_SESSION['user'];

//LOAD PRODUCTS FILE
$productsFile = __DIR__ . '/products.json';
$products = [];
if (file_exists($productsFile)) {
    $products = json_decode(file_get_contents($productsFile), true) ?? [];
}
if (!is_array($products)) $products = [];

//FILTERS
$search = strtolower($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'latest';
$categoryFilter = $_GET['category'] ?? '';

//FILTER PRODUCTS
$filtered = [];
foreach ($products as $p) {
    // if (($p['user_id'] ?? '') !== ($user['id'] ?? '')) continue;

    //CATEGORY FILTER
    if ($categoryFilter !== '' && ($p['category'] ?? '') !== $categoryFilter) continue;

    //SEARCH FILTER
    if ($search) {
        if (
            stripos($p['name'] ?? '', $search) === false &&
            stripos($p['description'] ?? '', $search) === false
        ) continue;
    }

    $filtered[] = $p;
}

$products = $filtered;

//SORTING
usort($products, function($a, $b) use ($sort) {

    if ($sort === 'name') {
        return strcmp(strtolower($a['name'] ?? ''), strtolower($b['name'] ?? ''));
    }

    if ($sort === 'price') {
        return ($a['price'] ?? 0) <=> ($b['price'] ?? 0);
    }

    //LATEST BY ID
    return strcmp($b['id'] ?? '', $a['id'] ?? '');
});
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Products - Bom Rangsit</title>
    <link rel="stylesheet" href="styles.css?v=4001">
</head>
<body>

<div class="header">
    <img src="logo.png" class="header-logo" alt="Logo">
    <a href="dashboard.php" class="logout-btn">🢤 Back</a>
</div>

<div class="page-container">

    <div class="heading-row">
        <h2>Products</h2>
        <a class="btn-add" href="add-product.php">+ New Product</a>
    </div>

    <form method="GET" class="filter-bar">

        <input class="search-input" 
               type="text" 
               name="search" 
               placeholder="Search..." 
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

        <button class="btn-search" type="submit">Search</button>

        <label class="sort-label">Sort by:</label>
        <select name="sort" class="sort-dropdown" onchange="this.form.submit()">
            <option value="latest" <?= ($sort=='latest'?'selected':'') ?>>Latest</option>
            <option value="name" <?= ($sort=='name'?'selected':'') ?>>Name (A–Z)</option>
            <option value="price" <?= ($sort=='price'?'selected':'') ?>>Price (Low → High)</option>
        </select>

        <label class="sort-label">Category:</label>
        <select name="category" class="sort-dropdown" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="Rims/Mags"      <?= ($categoryFilter=='Rims/Mags'?'selected':'') ?>>Rims/Mags</option>
            <option value="Swing Arms"    <?= ($categoryFilter=='Swing Arms'?'selected':'') ?>>Swing Arms</option>
            <option value="Exhaust"    <?= ($categoryFilter=='Exhaust'?'selected':'') ?>>Exhaust</option>
            <option value="Seats"    <?= ($categoryFilter=='Seats'?'selected':'') ?>>Seats</option>
            <option value="Accessories"  <?= ($categoryFilter=='Accessories'?'selected':'') ?>>Accessories</option>
        </select>

    </form>

    <table class="table">
        <thead>
            <tr>
                <th><div>Image</div></th>
                <th><div>Name</div></th>
                <th><div>Description</div></th>
                <th><div>Price</div></th>
                <th><div>Category</div></th>
                <th><div>Actions</div></th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>

                <td>
                    <?php if (!empty($p['image']) && file_exists(__DIR__ . '/uploads/' . $p['image'])): ?>
                        <img class="thumb" src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="">
                    <?php else: ?>
                        <span style="color:#777;">No Image</span>
                    <?php endif; ?>
                </td>

                <td><div class="cell-scroll"><?= htmlspecialchars($p['name'] ?? '') ?></div></td>

                <td><div class="cell-scroll"><?= nl2br(htmlspecialchars($p['description'] ?? '')) ?></div></td>

                <td>₱<?= number_format(floatval($p['price'] ?? 0), 2) ?></td>

                <td><div class="cell-scroll"><?= htmlspecialchars($p['category'] ?? '—') ?></div></td>

                <td>
                    <a class="btn-edit" href="edit-product.php?id=<?= urlencode($p['id'] ?? '') ?>">Edit</a>
                    <a class="btn-danger" href="delete-product.php?id=<?= urlencode($p['id'] ?? '') ?>" onclick="return confirm('Delete this product?')">Delete</a>
                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
