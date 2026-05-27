<?php
// ============================================================
// products.php — All Products Page
// Reads products.xml and displays them in a table
// Has an "Add Product" button linking to add_product.php
// ============================================================

$products_xml = simplexml_load_file('products.xml');
$products = [];
foreach ($products_xml->product as $p) {
    $products[] = [
        'id'       => (int)$p->id,
        'name'     => (string)$p->name,
        'category' => (string)$p->category,
        'price'    => (int)$p->price,
        'stock'    => (int)$p->stock,
    ];
}

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $xml    = simplexml_load_file('products.xml');

    for ($i = 0; $i < count($xml->product); $i++) {
        if ((int)$xml->product[$i]->id === $del_id) {
            unset($xml->product[$i]);
            break;
        }
    }
    // Save back to file
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    $dom->save('products.xml');

    header('Location: products.php?deleted=1');
    exit();
}

include 'header.php';
?>

<div class="page-content">

    <!-- Page title + Add Product button side by side -->
    <div class="page-header-row">
        <h2 class="page-title">📦 Products</h2>
        <a href="add_product.php" class="btn btn-blue">➕ Add Product</a>
    </div>

    <!-- Success messages -->
    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">✅ Product added successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">🗑 Product deleted.</div>
    <?php endif; ?>

    <!-- Products Table -->
    <table class="data-table full-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (UGX)</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" class="no-data">
                    No products yet. <a href="add_product.php">Add one now →</a>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td><span class="badge"><?= htmlspecialchars($p['category']) ?></span></td>
                <td>UGX <?= number_format($p['price']) ?></td>
                <td class="<?= $p['stock'] <= 3 ? 'low-stock' : '' ?>">
                    <?= $p['stock'] ?> units
                    <?= $p['stock'] <= 3 ? ' ⚠️' : '' ?>
                </td>
                <td>
                    <a href="?delete=<?= $p['id'] ?>"
                       class="btn btn-red btn-sm"
                       onclick="return confirm('Delete <?= htmlspecialchars($p['name']) ?>?')">
                        🗑 Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <p class="table-count">Showing <?= count($products) ?> product(s)</p>

</div>

<?php include 'footer.php'; ?>
