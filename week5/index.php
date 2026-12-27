<?php
require 'session_config.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Image,
               m.Alt, m.Level, m.Length'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$courses = $stmt->fetchAll();

$beginnerCourses = array_filter($courses, function ($course) {
    return $course['Level'] === 'Beginner';
});

$totalWeeks = array_sum(array_column($courses, 'Length'));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E Learn Nepal</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<header id="home">
    <img class="logo" src="E_learn.png" alt="E Learn Nepal">

    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="add.php">Add Course</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>

    <section>
        <h2>Featured Subjects</h2>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">

            <article>
                <h3>Computer Science</h3>
                <p>Computer Science is not just about computers. It is the study of computation and information...</p>
                <ul>
                    <li>Programming</li>
                    <li>Networking</li>
                    <li>Databases</li>
                </ul>
            </article>

            <article>
                <h3>Mathematics</h3>
                <p>Mathematics is the foundation of logic, problem solving, and modern technology.</p>
                <ul>
                    <li>Algebra</li>
                    <li>Statistics</li>
                    <li>Calculus</li>
                </ul>
            </article>

            <article>
                <h3>English</h3>
                <p>Strong English skills open doors in academia, careers, and global communication.</p>
                <ul>
                    <li>Reading</li>
                    <li>Writing</li>
                    <li>Grammar</li>
                </ul>
            </article>

        </div>
    </section>

    <section id="courses">
        <h2>Study Guides</h2>

        <form method="get" action="index.php">
            <input type="search" name="q" placeholder="Search"
                   value="<?= htmlspecialchars($search) ?>">

            <select name="filter">
                <option value="">All</option>
                <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <div class="courses">

            <?php if (!$courses): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($courses as $course): ?>
                <article>

                    <h3><?= htmlspecialchars($course['Title']) ?></h3>

                    <figure>
                        <?php if (!empty($course['Image'])): ?>
                            <img
                                src="uploads/<?= rawurlencode($course['Image']) ?>"
                                alt="<?= htmlspecialchars($course['Alt'] ?? '') ?>"
                            >
                        <?php endif; ?>

                        <figcaption>
                            <?= htmlspecialchars($course['Description'] ?? '') ?>
                        </figcaption>
                    </figure>

                    <span class="category-tag">
                        <?= htmlspecialchars($course['Level']) ?>
                    </span>

                    <p><?= htmlspecialchars((string) $course['Length']) ?> weeks</p>

                    <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>

                    <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>

                </article>
            <?php endforeach; ?>

        </div>

        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            $linkParams = ['page' => $i];

            if ($search !== '') {
                $linkParams['q'] = $search;
            }

            if ($filter !== '') {
                $linkParams['filter'] = $filter;
            }

            $url = 'index.php?' . http_build_query($linkParams);

            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
        }
        ?>

    </section>

    <section>
        <h2>Beginner Courses</h2>

        <div class="courses">

            <?php if (!$beginnerCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>
                <article>

                    <h3><?= htmlspecialchars($course['Title']) ?></h3>

                    <figure>
                        <?php if (!empty($course['Image'])): ?>
                            <img
                                src="uploads/<?= rawurlencode($course['Image']) ?>"
                                alt="<?= htmlspecialchars($course['Alt'] ?? '') ?>"
                            >
                        <?php endif; ?>

                        <figcaption>
                            <?= htmlspecialchars($course['Description'] ?? '') ?>
                        </figcaption>
                    </figure>

                    <span class="category-tag">
                        <?= htmlspecialchars($course['Level']) ?>
                    </span>

                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <section>
        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courses as $course): ?>
                <li>
                    <?= htmlspecialchars($course['Title']) ?>
                    - <?= htmlspecialchars((string) $course['Length']) ?> weeks
                </li>
            <?php endforeach; ?>
        </ul>

        <p>Total study time: <?= htmlspecialchars((string) $totalWeeks) ?> weeks</p>
    </section>

    <div class="content">

        <section id="resources">
            <h2>Practice Materials</h2>

            <article>
                <h3>Video Tutorial</h3>
                <p>Watch and learn programming basics.</p>
                <video width="300" controls>
                    <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                </video>
            </article>

            <article>
                <h3>Audio Lesson</h3>
                <p>Listen to a learning podcast.</p>
                <audio controls>
                    <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mp3">
                </audio>
            </article>
        </section>

        <aside>
            <h2>Study Tips</h2>
            <ul>
                <li>Study a little every day</li>
                <li>Take regular breaks</li>
                <li>Practice what you learn</li>
                <li>Join study groups</li>
            </ul>
        </aside>

    </div>

</main>

<footer id="about">
    <h3>E Learn Nepal</h3>
    <p>Learn something new every day.</p>
    <p>Copyright 2026 E Learn Nepal</p>
</footer>

</body>
</html>