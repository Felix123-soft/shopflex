<?php
// ============================================================
// add_product.php — Add New Product Form
// Reads the form, validates it, then writes to products.xml
// ============================================================

$error   = '';
$success = '';

// Repopulate fields on error
$name_val     = '';
$cat_val      = '';
$price_val    = '';
$stock_val    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name_val  = trim($_POST['name']     ?? '');
    $cat_val   = trim($_POST['category'] ?? '');
    $price_val = trim($_POST['price']    ?? '');
    $stock_val = trim($_POST['stock']    ?? '');

    // ---- Validation ----
    if (empty($name_val) || empty($cat_val) || empty($price_val) || empty($stock_val)) {
        $error = 'All fields are required.';
    } elseif (!is_numeric($price_val) || $price_val <= 0) {
        $error = 'Price must be a positive number.';
    } elseif (!is_numeric($stock_val) || $stock_val < 0) {
        $error = 'Stock must be a valid number.';
    } else {
        // ---- Load existing products ----
        $xml = simplexml_load_file('products.xml');

        // Find next ID
        $max_id = 0;
        foreach ($xml->product as $p) {
            if ((int)$p->id > $max_id) $max_id = (int)$p->id;
        }
        $new_id = $max_id + 1;

        // ---- Add new product ----
        $new = $xml->addChild('product');
        $new->addChild('id',       $new_id);
        $new->addChild('name',     htmlspecialchars($name_val, ENT_XML1, 'UTF-8'));
        $new->addChild('category', htmlspecialchars($cat_val,  ENT_XML1, 'UTF-8'));
        $new->addChild('price',    (int)$price_val);
        $new->addChild('stock',    (int)$stock_val);

        // ---- Save back to XML file ----
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput       = true;
        $dom->loadXML($xml->asXML());
        $dom->save('products.xml');

        // Redirect to products page with success message
        header('Location: products.php?added=1');
        exit();
    }
}

include 'header.php';
?>

<div class="page-content form-page">

    <div class="page-header-row">
        <h2 class="page-title">➕ Add New Product</h2>
        <a href="products.php" class="btn btn-gray">← Back to Products</a>
    </div>

    <p class="page-sub">Fill in the form below to add a product to the store.</p>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="" class="store-form">

        <div class="form-group">
            <label>PRODUCT NAME *</label>
            <input type="text" name="name"
                   placeholder="e.g. Bluetooth Speaker"
                   value="<?= htmlspecialchars($name_val) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>CATEGORY *</label>
            <select name="category" required>
                <option value="">-- Select a Category --</option>
                <?php
                $categories = ['Electronics', 'Furniture', 'Clothing', 'Food', 'Stationery', 'Other'];
                foreach ($categories as $cat):
                ?>
                    <option value="<?= $cat ?>" <?= $cat_val === $cat ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>PRICE (UGX) *</label>
                <input type="number" name="price"
                       placeholder="e.g. 45000"
                       value="<?= htmlspecialchars($price_val) ?>"
                       min="1" required>
            </div>

            <div class="form-group">
                <label>STOCK QUANTITY *</label>
                <input type="number" name="stock"
                       placeholder="e.g. 10"
                       value="<?= htmlspecialchars($stock_val) ?>"
                       min="0" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-blue btn-lg">✅ Save Product</button>
            <a href="products.php" class="btn btn-gray btn-lg">Cancel</a>
        </div>

    </form>

</div>

<?php include 'footer.php'; ?>
