<?php
require_once 'functions.php';
require_once 'functions.php'; // Safe to include again: require_once prevents redeclaration.

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build modern, responsive websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=85",
        "alt" => "Laptop displaying a web development workspace",
        "category" => ["Level" => "Beginner", "Length" => "6"]
    ],
    [
        "title" => "Mathematics",
        "description" => "Build confidence with algebra, geometry and essential problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=900&q=85",
        "alt" => "Mathematical equations and formulas",
        "category" => ["Level" => "Beginner", "Length" => "4"]
    ],
    [
        "title" => "Science",
        "description" => "Explore physics, chemistry and biology through clear explanations.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=85",
        "alt" => "Science laboratory glassware",
        "category" => ["Level" => "Intermediate", "Length" => "5"]
    ],
    [
        "title" => "English",
        "description" => "Improve grammar, writing, reading and everyday communication.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=85",
        "alt" => "Notebook and pen on a desk",
        "category" => ["Level" => "Beginner", "Length" => "4"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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
        <li><a href="#beginner">Beginner Courses</a></li>
        <li><a href="#media">Lessons</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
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
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=85"
                     alt="Students learning together">
            </figure>
        </section>

        <section id="courses">
            <h2>Popular Courses</h2>
            <div class="cards">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="card">
                        <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
                        <h3><?= e($course["title"]) ?></h3>
                        <p><?= e($course["description"]) ?></p>
                        <p class="course-meta">
                            <?= e($course["category"]["Level"]) ?> ·
                            <?= e(formatDuration($course["category"]["Length"])) ?>
                        </p>
                        <a href="#resources">View Resources</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>
            <div class="cards">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
                        <h3><?= e($course["title"]) ?></h3>
                        <p><?= e($course["description"]) ?></p>
                        <p class="course-meta">
                            <?= e($course["category"]["Level"]) ?> ·
                            <?= e(formatDuration($course["category"]["Length"])) ?>
                        </p>
                        <a href="#resources">View Resources</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="course-glance">
            <h2>Course at a Glance</h2>
            <ul class="resource-list">
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= e($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="total-study-time">
                <strong>Total study time:</strong> <?= e($totalWeeks) ?> weeks
            </p>
        </section>

        <section id="media">
            <h2>Video Lessons</h2>
            <div class="media">
                <figure class="media-placeholder">
                    <div class="media-icon" aria-hidden="true">▶</div>
                    <figcaption>Video lessons can be added here.</figcaption>
                </figure>
                <figure class="media-placeholder">
                    <div class="media-icon" aria-hidden="true">♫</div>
                    <figcaption>Audio lessons can be added here.</figcaption>
                </figure>
            </div>
        </section>

        <section id="resources">
            <h2>Study Resources</h2>
            <ul class="resource-list">
                <li><a href="#courses">Past Exam Papers</a></li>
                <li><a href="#courses">Study Notes</a></li>
                <li><a href="#courses">Weekly Quizzes</a></li>
                <li><a href="#courses">Reading Materials</a></li>
                <li><a href="#courses">Career Guides</a></li>
                <li><a href="#courses">Scholarship Information</a></li>
            </ul>
        </section>
    </main>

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
                <li><a href="#courses">Student Portal</a></li>
                <li><a href="#course-glance">Timetable</a></li>
                <li><a href="#contact">Help Center</a></li>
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
    <p class="copy">© 2026 StudyNest. All Rights Reserved.</p>
</footer>
</body>
</html>
