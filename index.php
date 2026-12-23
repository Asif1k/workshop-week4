<?php
require __DIR__ . '/connect.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// levels for the filter dropdown
$lv = $pdo->prepare('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
$lv->execute();
$levels = $lv->fetchAll();
$levelIds = array_map('strval', array_column($levels, 'LevelID'));
if (!in_array($filter, $levelIds, true)) {
    $filter = '';
}

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Image, m.ImageAlt'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Web links are used as they are; file names come from uploads/ or this folder
function imageSrc(string $image): string
{
    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }
    $name = basename(str_replace('\\', '/', $image));
    $folder = is_file(__DIR__ . '/uploads/' . $name) ? 'uploads/' : '';
    return $folder . rawurlencode($name);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest - Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>StudyNest</h1>
    <p>Learn smarter, grow faster, achieve bigger</p>
</header>

<nav>
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Lessons</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="add.php">Add Course</a></li>
    </ul>
</nav>

<div class="layout">

    <main>

        
        <section id="home" class="hero">
            <article>
                <h2>Start Your Learning Journey Today</h2>
                <p>
                    Access notes, tutorials, recorded lessons, quizzes and
                    study materials from a single platform.
                </p>
                <a href="#courses" class="btn">Explore Courses</a>
            </article>

            <figure>
                <img src="photo-1522202176988-66273c2fd55f.jpg"
                    alt="Students Learning">
            </figure>
        </section>

        
        <section id="courses">
            <h2>Popular Courses</h2>

            <form method="get" action="index.php" class="search">
                <input type="search" name="q" placeholder="Search"
                    value="<?= htmlspecialchars($search) ?>">
                <select name="filter">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['LevelID'] ?>"
                            <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <div class="cards">

                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article class="card">
                        <?php if (!empty($row['Image'])): ?>
                            <img src="<?= htmlspecialchars(imageSrc($row['Image'])) ?>"
                                alt="<?= htmlspecialchars($row['ImageAlt']) ?>">
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($row['Title']) ?></h3>
                        <p><?= htmlspecialchars($row['Description']) ?></p>
                        <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    </article>
                <?php endforeach; ?>

            </div>

            <p class="pages">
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
            </p>
        </section>

                <section id="media">
            <h2>Video Lessons</h2>

            <div class="media">

                <figure>
                    <video controls>
                        <source src="mov_bbb.mp4"
                            type="video/mp4">
                    </video>
                </figure>

                <figure>
                    <audio controls>
                        <source src="horse.mp3"
                            type="audio/mpeg">
                    </audio>
                </figure>

            </div>
        </section>

        
        <section id="resources">
            <h2>Study Resources</h2>

            <ul class="resource-list">
                <li><a href="#">Past Exam Papers</a></li>
                <li><a href="#">Study Notes</a></li>
                <li><a href="#">Weekly Quizzes</a></li>
                <li><a href="#">Reading Materials</a></li>
                <li><a href="#">Career Guides</a></li>
                <li><a href="#">Scholarship Information</a></li>
            </ul>

        </section>

    </main>

    <!-- Sidebar -->
    <aside>

        <section>
            <h3>Announcements</h3>
            <ul>
                <li>New Notes Uploaded</li>
                <li>Quiz Competition Next Week</li>
                <li>Science Workshop Open</li>
            </ul>
        </section>

        <section>
            <h3>Study Tips</h3>
            <ol>
                <li>Create Daily Goals</li>
                <li>Review Notes Regularly</li>
                <li>Practice Every Day</li>
            </ol>
        </section>

        <section>
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#">Student Portal</a></li>
                <li><a href="#">Timetable</a></li>
                <li><a href="#">Help Center</a></li>
            </ul>
        </section>

    </aside>

</div>

<footer id="contact">

    <section>
        <h4>StudyNest</h4>
        <p>Helping Students Learn Better.</p>
    </section>

    <section>
        <h4>Contact Us</h4>
        <p>support@studynest.com</p>
    </section>

    <section>
        <h4>Quick Links</h4>
        <a href="#courses">Courses</a>
    </section>

    <p class="copy">
        © 2026 StudyNest. All Rights Reserved.
    </p>

</footer>

</body>
</html>