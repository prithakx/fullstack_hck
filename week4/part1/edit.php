<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course SET Title = :title WHERE CourseID = :id'
        );

        $stmt->execute([
            'title' => $title,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Course</h1>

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

    <button type="submit">Save changes</button>
</form>

<a href="index.php">Back</a>

</body>
</html>