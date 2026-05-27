<?php
// ============================================================
// index.php — Dashboard / Overview Page
// Reads both XML files and shows summary stats + recent data
// ============================================================

// Load products XML
$products_xml = simplexml_load_file('products.xml');
$products     = [];
$total_stock  = 0;
foreach ($products_xml->product as $p) {
    $products[] = [
        'id'       => (int)$p->id,
        'name'     => (string)$p->name,
        'category' => (string)$p->category,
        'price'    => (int)$p->price,
        'stock'    => (int)$p->stock,
    ];
    $total_stock += (int)$p->stock;
}

// Load sales XML
$sales_xml    = simplexml_load_file('sales.xml');
$sales        = [];
$total_revenue = 0;
foreach ($sales_xml->sale as $s) {
    $sales[] = [
        'id'      => (int)$s->id,
        'product' => (string)$s->product,
        'qty'     => (int)$s->qty,
        'total'   => (int)$s->total,
        'date'    => (string)$s->date,
    ];
    $total_revenue += (int)$s->total;
}

$total_products = count($products);
$total_sales    = count($sales);

// Recent 3 sales for the activity table
$recent_sales = array_slice(array_reverse($sales), 0, 3);

include 'header.php';
?>

<div class="dashboard">

    <h2 class="page-title">🏠 Dashboard Overview</h2>

    <!-- ===== STAT CARDS ===== -->
    <div class="stat-cards">

        <div class="card card-blue">
            <div class="card-icon">📦</div>
            <div class="card-info">
                <div class="card-num"><?= $total_products ?></div>
                <div class="card-lbl">Total Products</div>
            </div>
        </div>

        <div class="card card-green">
            <div class="card-icon">📊</div>
            <div class="card-info">
                <div class="card-num"><?= $total_sales ?></div>
                <div class="card-lbl">Total Sales</div>
            </div>
        </div>

        <div class="card card-orange">
            <div class="card-icon">🏷</div>
            <div class="card-info">
                <div class="card-num"><?= $total_stock ?></div>
                <div class="card-lbl">Units in Stock</div>
            </div>
        </div>

        <div class="card card-purple">
            <div class="card-icon">💰</div>
            <div class="card-info">
                <div class="card-num">UGX <?= number_format($total_revenue) ?></div>
                <div class="card-lbl">Total Revenue</div>
            </div>
        </div>

    </div><!-- end stat-cards -->

    <!-- ===== TWO COLUMN: recent sales + quick links ===== -->
    <div class="dash-cols">

        <!-- Recent Sales table -->
        <div class="dash-box">
            <div class="box-header">
                <span>📋 Recent Sales</span>
                <a href="sales.php" class="box-link">View All →</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recent_sales as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['product']) ?></td>
                        <td><?= $s['qty'] ?></td>
                        <td>UGX <?= number_format($s['total']) ?></td>
                        <td><?= $s['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recent_sales)): ?>
                    <tr><td colspan="4" class="no-data">No sales yet</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Quick Links -->
        <div class="dash-box">
            <div class="box-header"><span>⚡ Quick Actions</span></div>
            <div class="quick-links">
                <a href="add_product.php" class="quick-btn qb-blue">➕ Add New Product</a>
                <a href="add_sale.php"    class="quick-btn qb-green">➕ Record a Sale</a>
                <a href="products.php"    class="quick-btn qb-gray">📦 View All Products</a>
                <a href="sales.php"       class="quick-btn qb-gray">📊 View All Sales</a>
            </div>
        </div>

    </div><!-- end dash-cols -->

</div><!-- end dashboard -->

<?php include 'footer.php'; ?>
