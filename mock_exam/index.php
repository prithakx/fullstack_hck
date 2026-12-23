<?php
require_once "db.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="page-header">
            <div>
                <h1>Product Management</h1>
                <p>Manage your product inventory.</p>
            </div>
            <a class="button" href="add.php">Add Product</a>
        </header>

        <?php if (isset($_GET["success"])): ?>
            <p class="message">Product <?= htmlspecialchars($_GET["success"]) ?> successfully.</p>
        <?php endif; ?>

        <section class="card">
            <h2>Products</h2>
            <?php if (count($products) > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$product["id"]) ?></td>
                                    <td><?= htmlspecialchars($product["name"]) ?></td>
                                    <td><?= htmlspecialchars($product["category"]) ?></td>
                                    <td>Rs. <?= htmlspecialchars(number_format((float)$product["price"], 2)) ?></td>
                                    <td><?= htmlspecialchars((string)$product["quantity"]) ?></td>
                                    <td><?= htmlspecialchars($product["description"] ?? "") ?></td>
                                    <td class="actions">
                                        <a class="button small secondary" href="edit.php?id=<?= urlencode((string)$product["id"]) ?>">Edit</a>
                                        <form action="delete.php" method="post" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$product["id"]) ?>">
                                            <button class="button small danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No products found. Add your first product.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
