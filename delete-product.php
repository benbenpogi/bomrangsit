<?php

//START SESSION
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$user = $_SESSION['user'];
$user_id = $user['id'] ?? '';

//LOAD PRODUCTS FILE
$productsFile = __DIR__ . '/products.json';
$products = [];
if (file_exists($productsFile)) {
    $products = json_decode(file_get_contents($productsFile), true) ?? [];
}
if (!is_array($products)) $products = [];

//ID TO DELETE
$id = $_GET['id'] ?? '';
$changed = false;

//FIND PRODUCT
foreach ($products as $i => $p) {

    //MATCH
    if (($p['id'] ?? '') === $id && ($p['user_id'] ?? '') === $user_id) {
        
        //DELETE IMAGE
        if (!empty($p['image']) && file_exists(__DIR__ . '/uploads/' . $p['image'])) {
            @unlink(__DIR__ . '/uploads/' . $p['image']);
        }

        //REMOVE PRODUCT
        array_splice($products, $i, 1);
        $changed = true;
        break;
    }
}

//SAVE UPDATED LIST
if ($changed) {
    file_put_contents($productsFile, json_encode($products, JSON_PRETTY_PRINT));
}

//GO BACK
header("Location: product-list.php");
exit;
