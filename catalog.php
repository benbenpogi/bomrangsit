<?php

//START SESSION
session_start();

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

//SORT OPTIONS
usort($products, function($a, $b) use ($sort) {
    if ($sort === 'name') return strcmp(strtolower($a['name'] ?? ''), strtolower($b['name'] ?? ''));
    if ($sort === 'price') return ($a['price'] ?? 0) <=> ($b['price'] ?? 0);
    return strcmp($b['id'] ?? '', $a['id'] ?? '');
});
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Catalog - Bom Rangsit</title>
    <link rel="stylesheet" href="styles.css?v=5001">

    <!--FOR EXPANDING DETAILS-->
    <script>
    function toggleExpand(id){
        var box = document.getElementById('box-' + id);
        if (!box) return;
        box.style.display = (box.style.display === 'block') ? 'none' : 'block';
    }
    </script>

</head>
<body class="catalog-page">

<div class="header">
    <img src="logo.png" class="header-logo" alt="Logo">
    <a href="dashboard.php" class="logout-btn">🢤 Back</a>
</div>

<!--FILTERS-->
<div class="catalog-filter-wrapper">

    <form method="GET" class="filter-bar">

        <!--SEARCH INPUT-->
        <input class="search-input" type="text" name="search" placeholder="Search..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

        <button class="btn-search" type="submit">Search</button>

        <!--SORT-->
        <label class="sort-label">Sort by:</label>
        <select name="sort" class="sort-dropdown" onchange="this.form.submit()">
            <option value="latest" <?= ($sort=='latest'?'selected':'') ?>>Latest</option>
            <option value="name" <?= ($sort=='name'?'selected':'') ?>>Name (A–Z)</option>
            <option value="price" <?= ($sort=='price'?'selected':'') ?>>Price (Low → High)</option>
        </select>

        <!--CATEGORY FILTER-->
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
</div>

<div class="promo-banner">
    <img src="banner.jpg" alt="Promo Banner">
</div>

<div class="page-container">

    <div class="grid">
        <?php foreach ($products as $p): ?>
            <div class="card"
                onclick="openModal(
                    `<?= htmlspecialchars($p['name']) ?>`,
                    `<?= number_format(floatval($p['price']), 2) ?>`,
                    `<?= htmlspecialchars($p['category']) ?>`,
                    `<?= htmlspecialchars($p['description']) ?>`,
                    `uploads/<?= htmlspecialchars($p['image']) ?>`
                )">

                <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="">
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <div class="price">₱<?= number_format(floatval($p['price']), 2) ?></div>

            </div>

        <?php endforeach; ?>
    </div>
</div>

<div id="productModal" class="modal-overlay">
    <div class="modal-box">
        
        <div class="modal-left">
            <h2 id="modalName"></h2>
            <div class="modal-price" id="modalPrice"></div>
            <div class="modal-category" id="modalCategory"></div>

            <div class="modal-description" id="modalDescription"></div>
        </div>

        <div class="modal-right">
            <img id="modalImage" src="" alt="">
        </div>

        <button class="modal-close" onclick="closeModal()">×</button>
    </div>
</div>

<script>
function openModal(name, price, category, description, image) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalPrice').innerText = "₱" + price;
    document.getElementById('modalCategory').innerText = "Category: " + category;
    document.getElementById('modalDescription').innerHTML = description.replace(/\n/g, "<br>");
    document.getElementById('modalImage').src = image;

    document.getElementById('productModal').classList.add('show');
}

function closeModal() {
    document.getElementById('productModal').classList.remove('show');
}
</script>


</body>
</html>





