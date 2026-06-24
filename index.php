<?php
require_once 'auth.php';
require_once 'config.php';
requireLogin();

$search   = $_GET['search']   ?? '';
$category = $_GET['category'] ?? '';

$where = [];

if (!empty($search)) {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $where[] = "(p.name LIKE '%$search_escaped%' OR p.description LIKE '%$search_escaped%')";
}

if (!empty($category)) {
    $category = (int)$category;
    $where[] = "p.category_id = $category";
}

$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "
    SELECT p.id, p.name, p.description, p.price, p.stock,
           c.name AS category, s.name AS supplier
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN suppliers  s ON p.supplier_id  = s.id
    $whereSQL
    ORDER BY p.id
";
$result = mysqli_query($conn, $sql);

$summary_sql = "
    SELECT
        COUNT(*)                                              AS total_products,
        SUM(COALESCE(p.stock, 0))                             AS total_stock,
        SUM(COALESCE(p.price, 0) * COALESCE(p.stock, 0))       AS total_value,
        SUM(CASE WHEN COALESCE(p.stock, 0) < 20 THEN 1 ELSE 0 END) AS low_stock
    FROM products p
    $whereSQL
";
$summaryResult = mysqli_query($conn, $summary_sql);
$summary = $summaryResult ? mysqli_fetch_assoc($summaryResult) : null;
if (!$summary) {
    $summary = [
        'total_products' => 0,
        'total_stock'    => 0,
        'total_value'    => 0,
        'low_stock'      => 0,
    ];
}
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inventory System</title>
    <link rel="stylesheet" href="style.css?">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Product Inventory</h2>


</div>

<form method="GET" class="filter-form">
    <input type="text" name="search"
           placeholder="Search product..."
           value="<?php echo htmlspecialchars($search); ?>">
    <select name="category">
        <option value="">All Categories</option>
        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
            <option value="<?php echo $cat['id']; ?>"
                <?php if ($category == $cat['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filter</button>
</form>

<div class="cards">
    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $summary['total_products'] ?? 0; ?></p>
    </div>
    <div class="card">
        <h3>Total Stock</h3>
        <p><?php echo $summary['total_stock'] ?? 0; ?></p>
    </div>
    <div class="card">
        <h3>Inventory Value</h3>
        <p>₱<?php echo number_format($summary['total_value'] ?? 0, 2); ?></p>
    </div>
    <div class="card">
        <h3>Low Stock</h3>
        <p><?php echo $summary['low_stock'] ?? 0; ?></p>
    </div>
</div>

<table class="product-table" border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Description</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Category</th>
        <th>Supplier</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr class="<?php echo ((int)$row['stock'] < 20) ? 'low-stock' : ''; ?>">
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>
        <td>₱<?php echo number_format($row['price'], 2); ?></td>
        <td><?php echo $row['stock']; ?></td>
        <td><?php echo htmlspecialchars($row['category']); ?></td>
        <td><?php echo htmlspecialchars($row['supplier']); ?></td>
        <td>
            <?php if (isAdmin()): ?>
                <a class="btn-edit"   href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn-delete" href="delete.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Delete this product?');">Delete</a>
            <?php else: ?>
                <span class="text-muted">view only</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
