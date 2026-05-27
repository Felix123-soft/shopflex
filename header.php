<?php
// header.php — shared navigation bar included on every page

// Figure out which page is active so we can highlight the nav link
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEase Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== TOP BANNER ===== -->
<div class="banner">
    <div class="banner-inner">
        <div class="banner-logo">🛒 <span>SHOPEASE STORE</span></div>
        <div class="banner-sub">Quality Products at Great Prices</div>
    </div>
</div>

<!-- ===== NAVIGATION ===== -->
<nav class="navbar">
    <a href="index.php"       class="nav-link <?= $current==='index.php'       ? 'active':'' ?>">🏠 OVERVIEW</a>
    <a href="products.php"    class="nav-link <?= $current==='products.php'    ? 'active':'' ?>">📦 PRODUCTS</a>
    <a href="sales.php"       class="nav-link <?= $current==='sales.php'       ? 'active':'' ?>">📊 SALES</a>
    <a href="add_product.php" class="nav-link <?= $current==='add_product.php' ? 'active':'' ?>">➕ ADD PRODUCT</a>
    <a href="add_sale.php"    class="nav-link <?= $current==='add_sale.php'    ? 'active':'' ?>">➕ ADD SALE</a>
</nav>

<div class="page-body">
