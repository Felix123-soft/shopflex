<?php
// ============================================================
// sales.php — All Sales Page
// Reads sales.xml and shows a full table of every sale
// Has an "Add Sale" button linking to add_sale.php
// ============================================================

$sales_xml = simplexml_load_file('sales.xml');
$sales     = [];
$total_rev = 0;

foreach ($sales_xml->sale as $s) {
    $sales[] = [
        'id'      => (int)$s->id,
        'product' => (string)$s->product,
        'qty'     => (int)$s->qty,
        'price'   => (int)$s->price,
        'total'   => (int)$s->total,
        'date'    => (string)$s->date,
    ];
    $total_rev += (int)$s->total;
}

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $xml    = simplexml_load_file('sales.xml');

    for ($i = 0; $i < count($xml->sale); $i++) {
        if ((int)$xml->sale[$i]->id === $del_id) {
            unset($xml->sale[$i]);
            break;
        }
    }
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    $dom->save('sales.xml');

    header('Location: sales.php?deleted=1');
    exit();
}

include 'header.php';
?>

<div class="page-content">

    <!-- Page title + Add Sale button -->
    <div class="page-header-row">
        <h2 class="page-title">📊 Sales Records</h2>
        <a href="add_sale.php" class="btn btn-green">➕ Add Sale</a>
    </div>

    <!-- Success messages -->
    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">✅ Sale recorded successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">🗑 Sale record deleted.</div>
    <?php endif; ?>

    <!-- Total Revenue Banner -->
    <?php if (!empty($sales)): ?>
    <div class="revenue-banner">
        💰 Total Revenue: <strong>UGX <?= number_format($total_rev) ?></strong>
        &nbsp;|&nbsp; <?= count($sales) ?> sale(s) recorded
    </div>
    <?php endif; ?>

    <!-- Sales Table -->
    <table class="data-table full-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty Sold</th>
                <th>Unit Price</th>
                <th>Total</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($sales)): ?>
            <tr>
                <td colspan="7" class="no-data">
                    No sales yet. <a href="add_sale.php">Record one now →</a>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($sales as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><strong><?= htmlspecialchars($s['product']) ?></strong></td>
                <td><?= $s['qty'] ?></td>
                <td>UGX <?= number_format($s['price']) ?></td>
                <td class="total-cell">UGX <?= number_format($s['total']) ?></td>
                <td><?= htmlspecialchars($s['date']) ?></td>
                <td>
                    <a href="?delete=<?= $s['id'] ?>"
                       class="btn btn-red btn-sm"
                       onclick="return confirm('Delete this sale record?')">
                        🗑 Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
        <?php if (!empty($sales)): ?>
        <tfoot>
            <tr class="total-row">
                <td colspan="4"><strong>GRAND TOTAL</strong></td>
                <td colspan="3"><strong>UGX <?= number_format($total_rev) ?></strong></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

</div>

<?php include 'footer.php'; ?>
