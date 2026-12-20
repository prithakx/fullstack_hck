<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Course (Title) VALUES (:title)'
        );

        $stmt->execute(['title' => $title]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Course</h1>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <label for="title">Title</label>

    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <button type="submit">Add</button>
</form>

<a href="index.php">Back</a>

</body>
</html>