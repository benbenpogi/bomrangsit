<?php

//START SESSION
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - Bom Rangsit</title>
    <link rel="stylesheet" href="styles.css?v=2001">
</head>

<body>

<div class="header">
    <img src="logo.png" class="header-logo">
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="page-container">
    <div class="dashboard-box-container">
    
    <!--BUTTON: MANAGE PRODUCTS-->
    <a href="product-list.php" class="dash-box">
        <img src="manage.png" class="dash-icon">
        <h3>Manage Products</h3>
    </a>

    <!--BUTTON: VIEW CATALOG-->
    <a href="catalog.php" class="dash-box">
        <img src="catalog.png" class="dash-icon">
        <h3>View Catalog</h3>
    </a>

</div>

</div>

</body>
</html>


