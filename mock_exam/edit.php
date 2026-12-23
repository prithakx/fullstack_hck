<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $category = trim($_POST["category"] ?? "");
    $quantity = $_POST["quantity"] ?? "";

    if ($name === "" || $category === "" || $price === "" || $quantity === "") {
        $error = "Please complete all required fields.";
    } elseif (!is_numeric($price) || (float)$price < 0 || filter_var($quantity, FILTER_VALIDATE_INT) === false || (int)$quantity < 0) {
        $error = "Enter a valid price and a whole-number quantity.";
    } else {
        $update = $pdo->prepare(
            "UPDATE products
             SET name = ?, description = ?, price = ?, category = ?, quantity = ?
             WHERE id = ?"
        );
        $update->execute([$name, $description, $price, $category, $quantity, $id]);

        header("Location: index.php?success=updated");
        exit;
    }

    $product["name"] = $name;
    $product["description"] = $description;
    $product["price"] = $price;
    $product["category"] = $category;
    $product["quantity"] = $quantity;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container narrow">
        <a class="back-link" href="index.php">&larr; Back to products</a>
        <section class="card">
            <h1>Edit Product</h1>
            <?php if ($error !== ""): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <form method="post" action="edit.php?id=<?= urlencode((string)$id) ?>">
                <label for="name">Product name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($product["name"]) ?>" required>

                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <?php foreach (["Electronics", "Clothing", "Stationery", "Other"] as $item): ?>
                        <option value="<?= htmlspecialchars($item) ?>" <?= $product["category"] === $item ? "selected" : "" ?>>
                            <?= htmlspecialchars($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="price">Price (Rs.)</label>
                <input type="number" id="price" name="price" min="0" step="0.01" value="<?= htmlspecialchars((string)$product["price"]) ?>" required>

                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?= htmlspecialchars((string)$product["quantity"]) ?>" required>

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= htmlspecialchars($product["description"] ?? "") ?></textarea>

                <button type="submit">Update Product</button>
            </form>
        </section>
    </main>
</body>
</html>
