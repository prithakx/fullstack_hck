<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, Level, Length, Image FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$description = $record['Description'] ?? '';
$level = $record['Level'] ?? 'Beginner';
$length = $record['Length'] ?? 1;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $length = (int) ($_POST['length'] ?? 0);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'])) {
        $errors[] = 'Please choose a level.';
    }

    if ($length < 1) {
        $errors[] = 'Length must be at least 1 week.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title,
                     Description = :description,
                     Level = :level,
                     Length = :length,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'length' => $length,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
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

<header>
    <a href="logout.php">Logout</a>
</header>

<h1>Edit Course</h1>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>

    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <input type="text" id="description" name="description"
           value="<?= htmlspecialchars($description) ?>">

    <label for="level">Level</label>
    <select id="level" name="level">
        <option <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
        <option <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
        <option <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
    </select>

    <label for="length">Length (weeks)</label>
    <input type="number" id="length" name="length" min="1"
           value="<?= htmlspecialchars((string) $length) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>

    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
</form>

<a href="index.php">Back</a>

</body>
</html>