<?php
// ============================================================
// add_sale.php — Record a New Sale
// Loads products from products.xml so the dropdown is dynamic
// Writes the new sale into sales.xml
// ============================================================

$error   = '';
$prod_val = '';
$qty_val  = '';
$date_val = date('Y-m-d'); // default to today

// Load products for the dropdown
$products_xml = simplexml_load_file('products.xml');
$products = [];
foreach ($products_xml->product as $p) {
    $products[] = [
        'name'  => (string)$p->name,
        'price' => (int)$p->price,
        'stock' => (int)$p->stock,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prod_val = trim($_POST['product']  ?? '');
    $qty_val  = trim($_POST['qty']      ?? '');
    $date_val = trim($_POST['date']     ?? '');

    // ---- Validation ----
    if (empty($prod_val) || empty($qty_val) || empty($date_val)) {
        $error = 'All fields are required.';
    } elseif (!is_numeric($qty_val) || $qty_val <= 0) {
        $error = 'Quantity must be a positive number.';
    } else {
        // Find unit price of selected product
        $unit_price = 0;
        foreach ($products as $p) {
            if ($p['name'] === $prod_val) {
                $unit_price = $p['price'];
                break;
            }
        }

        if ($unit_price === 0) {
            $error = 'Selected product not found.';
        } else {
            $total = $unit_price * (int)$qty_val;

            // ---- Load existing sales and get next ID ----
            $xml    = simplexml_load_file('sales.xml');
            $max_id = 0;
            foreach ($xml->sale as $s) {
                if ((int)$s->id > $max_id) $max_id = (int)$s->id;
            }
            $new_id = $max_id + 1;

            // ---- Append new sale ----
            $new = $xml->addChild('sale');
            $new->addChild('id',      $new_id);
            $new->addChild('product', htmlspecialchars($prod_val, ENT_XML1, 'UTF-8'));
            $new->addChild('qty',     (int)$qty_val);
            $new->addChild('price',   $unit_price);
            $new->addChild('total',   $total);
            $new->addChild('date',    htmlspecialchars($date_val, ENT_XML1, 'UTF-8'));

            // ---- Save ----
            $dom = new DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = false;
            $dom->formatOutput       = true;
            $dom->loadXML($xml->asXML());
            $dom->save('sales.xml');

            header('Location: sales.php?added=1');
            exit();
        }
    }
}

include 'header.php';
?>

<div class="page-content form-page">

    <div class="page-header-row">
        <h2 class="page-title">➕ Add New Sale</h2>
        <a href="sales.php" class="btn btn-gray">← Back to Sales</a>
    </div>

    <p class="page-sub">Fill in the form below to record a sale. The unit price is auto-filled from the product list.</p>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="alert alert-error">
            ⚠️ No products available. <a href="add_product.php">Add a product first →</a>
        </div>
    <?php else: ?>

    <form method="post" action="" class="store-form">

        <div class="form-group">
            <label>PRODUCT *</label>
            <!-- When the user picks a product, JS fills in the price preview -->
            <select name="product" id="product-select" required
                    onchange="updatePrice(this)">
                <option value="">-- Select a Product --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= htmlspecialchars($p['name']) ?>"
                            data-price="<?= $p['price'] ?>"
                            <?= $prod_val === $p['name'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                        (UGX <?= number_format($p['price']) ?>)
                        — Stock: <?= $p['stock'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Price preview (read-only, auto-filled by JS) -->
        <div class="form-group">
            <label>UNIT PRICE (UGX)</label>
            <input type="text" id="price-preview" placeholder="Auto-filled when you pick a product"
                   readonly style="background:#f0f4f8; cursor:not-allowed;">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>QUANTITY SOLD *</label>
                <input type="number" name="qty" id="qty-input"
                       placeholder="e.g. 2"
                       value="<?= htmlspecialchars($qty_val) ?>"
                       min="1" required
                       oninput="updateTotal()">
            </div>

            <div class="form-group">
                <label>SALE DATE *</label>
                <input type="date" name="date"
                       value="<?= htmlspecialchars($date_val) ?>"
                       required>
            </div>
        </div>

        <!-- Total preview -->
        <div class="form-group">
            <label>CALCULATED TOTAL</label>
            <input type="text" id="total-preview" placeholder="Calculated automatically"
                   readonly style="background:#f0f4f8; font-weight:bold; cursor:not-allowed;">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-green btn-lg">✅ Record Sale</button>
            <a href="sales.php" class="btn btn-gray btn-lg">Cancel</a>
        </div>

    </form>

    <?php endif; ?>

</div>

<script>
// Auto-fill unit price and total when product is selected
function updatePrice(select) {
    var option = select.options[select.selectedIndex];
    var price  = option.getAttribute('data-price') || '';
    document.getElementById('price-preview').value =
        price ? 'UGX ' + parseInt(price).toLocaleString() : '';
    updateTotal();
}

function updateTotal() {
    var select = document.getElementById('product-select');
    var option = select.options[select.selectedIndex];
    var price  = parseInt(option.getAttribute('data-price') || '0');
    var qty    = parseInt(document.getElementById('qty-input').value || '0');
    var total  = price * qty;
    document.getElementById('total-preview').value =
        (total > 0) ? 'UGX ' + total.toLocaleString() : '';
}
</script>

<?php include 'footer.php'; ?>
