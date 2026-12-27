<?php
require_once 'connect.php';
require_once 'functions.php';

// Search and filter
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if (!in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

// Build WHERE conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count matching courses
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM Course $whereSQL");
$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

// Get courses for this page
$sql = "
    SELECT *
    FROM Course
    $whereSQL
    ORDER BY CourseID DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$featuredCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Original Workshop functions
$beginnerCourses = getCoursesByLevel($featuredCourses, 'Beginner');
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

// Badge colour
function getCourseColor($level) {
    $level = strtolower($level);

    if ($level === 'beginner') {
        return 'blue';
    } elseif ($level === 'intermediate') {
        return 'purple';
    } else {
        return 'orange';
    }
}

// Keep search and filter when changing page
$queryString = http_build_query([
    'q' => $search,
    'filter' => $filter
]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS | Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="logo">
            <span class="logo-icon">N</span>
            <div>
                <h1>NEXUS</h1>
                <p>STUDENT LEARNING HUB</p>
            </div>
        </div>

        <nav class="navigation">
            <a href="#home" class="active">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>

        <a href="#resources" class="header-btn">Explore Library ↗</a>
    </header>


    <!-- Main Content -->
    <main id="home">

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <span class="eyebrow">✦ YOUR KNOWLEDGE STARTS HERE</span>

                <h2>Learn smarter.<br>
                    <span>Go further.</span>
                </h2>

                <p>
                    A space built for curious minds. Discover useful
                    learning materials, explore new subjects and build
                    skills that matter for your future.
                </p>

                <div class="hero-buttons">
                    <a href="#courses" class="primary-btn">Explore Courses →</a>
                    <a href="#resources" class="secondary-btn">Browse Resources</a>
                </div>

                <div class="hero-stats">
                    <div>
                        <h3>12+</h3>
                        <p>Learning Topics</p>
                    </div>
                    <div>
                        <h3>50+</h3>
                        <p>Study Resources</p>
                    </div>
                    <div>
                        <h3>24/7</h3>
                        <p>Access Anytime</p>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=85"
                    alt="Students studying and working together around a table">

                <div class="image-label">
                    <span>✦</span>
                    Knowledge is power.
                </div>
            </div>
        </section>


        <!-- Main Layout -->
        <div class="page-layout">

            <div class="main-content">

                <!-- Courses from Database -->
                <section id="courses" class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">WHAT TO LEARN</span>
                            <h2>Explore subjects</h2>
                            <p>Find something interesting and start learning.</p>
                        </div>

                        <a href="add.php" class="view-link">+ Add Course</a>
                    </div>

                    <!-- Search and Filter -->
                    <form method="GET" action="index.php" class="course-search">

                        <input
                            type="text"
                            name="q"
                            placeholder="Search courses..."
                            value="<?= e($search) ?>">

                        <select name="filter">
                            <option value="">All levels</option>
                            <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                            <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                            <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                        </select>

                        <button type="submit">Search</button>
                        <a href="index.php">Reset</a>

                    </form>

                    <div class="course-grid">

                        <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <?php if (!empty($course['ImageURL'])): ?>
                                <img
                                    src="<?= e(courseImagePath($course['ImageURL'])) ?>"
                                    alt="<?= e($course['ImageAlt'] ?? '') ?>">
                            <?php endif; ?>

                            <div class="course-info">

                                <span class="category <?= getCourseColor($course['Level']) ?>">
                                    <?= e(strtoupper($course['Level'])) ?>
                                </span>

                                <h3><?= e($course['CourseName']) ?></h3>

                                <p><?= e($course['Description']) ?></p>

                                <p><?= e(formatDuration($course['DurationWeeks'])) ?></p>

                                <?php if (!empty($course['CourseLink'])): ?>
                                    <a href="<?= e($course['CourseLink']) ?>"
                                       target="_blank" rel="noopener noreferrer">
                                        Start learning ↗
                                    </a>
                                <?php endif; ?>

                                <div class="course-actions">
                                    <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">
                                        Delete
                                    </a>
                                </div>

                            </div>
                        </article>

                        <?php endforeach; ?>

                        <?php if (empty($featuredCourses)): ?>
                            <p>No courses have been added yet.</p>
                        <?php endif; ?>

                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a
                                    href="index.php?<?= e($queryString) ?>&page=<?= $i ?>"
                                    class="<?= $page === $i ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>

                        </div>
                    <?php endif; ?>

                </section>


                <!-- Beginner Courses -->
                <section id="beginner" class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">START HERE</span>
                            <h2>Beginner courses</h2>
                            <p>New to learning? These are the perfect first step.</p>
                        </div>
                    </div>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <?php if (!empty($course['ImageURL'])): ?>
                                <img
                                    src="<?= e(courseImagePath($course['ImageURL'])) ?>"
                                    alt="<?= e($course['ImageAlt'] ?? '') ?>">
                            <?php endif; ?>

                            <div class="course-info">

                                <span class="category blue">
                                    <?= e(strtoupper($course['Level'])) ?>
                                </span>

                                <h3><?= e($course['CourseName']) ?></h3>

                                <p><?= e($course['Description']) ?></p>

                                <?php if (!empty($course['CourseLink'])): ?>
                                    <a href="<?= e($course['CourseLink']) ?>"
                                       target="_blank" rel="noopener noreferrer">
                                        Start learning ↗
                                    </a>
                                <?php endif; ?>

                            </div>
                        </article>

                        <?php endforeach; ?>

                        <?php if (empty($beginnerCourses)): ?>
                            <p>No beginner courses available on this page.</p>
                        <?php endif; ?>

                    </div>
                </section>


                <!-- Course at a Glance -->
                <section id="glance" class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">QUICK OVERVIEW</span>
                            <h2>Course at a glance</h2>
                            <p>Every course and how long it takes.</p>
                        </div>
                    </div>

                    <div class="sidebar-card">

                        <ul class="tips-list">
                            <?php foreach ($courseSummaries as $summary): ?>
                                <li><?= e($summary) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <p style="margin-top:15px;color:var(--blue);font-size:13px;">
                            Total study time on this page: <?= (int)$totalWeeks ?> weeks
                        </p>

                    </div>
                </section>


                <!-- Resources -->
                <section id="resources" class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">YOUR STUDY TOOLKIT</span>
                            <h2>Learning resources</h2>
                            <p>Useful materials to support your academic journey.</p>
                        </div>
                    </div>

                    <div class="resource-list">

                        <article class="resource-card">
                            <div class="resource-icon">📘</div>
                            <div class="resource-details">
                                <h3>Study Notes & Guides</h3>
                                <p>Organized notes, summaries and revision materials.</p>
                                <a href="https://www.w3schools.com/" target="_blank">Explore notes ↗</a>
                            </div>
                            <span class="resource-tag">NOTES</span>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">💻</div>
                            <div class="resource-details">
                                <h3>Programming Tutorials</h3>
                                <p>Learn HTML, CSS, Python and other programming languages.</p>
                                <a href="https://developer.mozilla.org/" target="_blank">Explore tutorials ↗</a>
                            </div>
                            <span class="resource-tag">TUTORIALS</span>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">📝</div>
                            <div class="resource-details">
                                <h3>Practice & Assessments</h3>
                                <p>Test your knowledge through exercises and quizzes.</p>
                                <a href="https://www.codecademy.com/" target="_blank">Start practising ↗</a>
                            </div>
                            <span class="resource-tag">PRACTICE</span>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">📚</div>
                            <div class="resource-details">
                                <h3>Online Libraries</h3>
                                <p>Discover books, research papers and academic material.</p>
                                <a href="https://scholar.google.com/" target="_blank">Browse library ↗</a>
                            </div>
                            <span class="resource-tag">LIBRARY</span>
                        </article>

                    </div>
                </section>


                <!-- Multimedia -->
                <section id="media" class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">LEARN DIFFERENTLY</span>
                            <h2>Multimedia corner</h2>
                            <p>Learning doesn't have to be limited to reading.</p>
                        </div>
                    </div>

                    <div class="media-grid">

                        <article class="media-card">

                            <div class="media-title">
                                <span>▶</span>
                                <div>
                                    <h3>Visual Learning</h3>
                                    <p>Watch and observe</p>
                                </div>
                            </div>

                            <video controls poster="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80">
                                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                                Your browser does not support the video element.
                            </video>

                            <p class="media-description">
                                Take a short visual break and observe a flower
                                opening through this nature video.
                            </p>

                        </article>


                        <article class="media-card audio-card">

                            <div class="media-title">
                                <span>♫</span>
                                <div>
                                    <h3>Audio Learning</h3>
                                    <p>Listen and concentrate</p>
                                </div>
                            </div>

                            <div class="audio-art">
                                <div class="audio-symbol">♫</div>
                                <p>FOCUS MODE</p>
                                <h3>Study Soundtrack</h3>
                            </div>

                            <audio controls>
                                <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>

                            <p class="media-description">
                                Listen to instrumental music while revising
                                your notes or working on assignments.
                            </p>

                        </article>

                    </div>
                </section>


                <!-- Featured Image -->
                <section class="content-section">

                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">A LITTLE INSPIRATION</span>
                            <h2>Make learning a habit</h2>
                        </div>
                    </div>

                    <figure class="featured-figure">

                        <img
                            src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=85"
                            alt="Tall bookshelves filled with books inside a library">

                        <figcaption>
                            Every book opens a new door. Make time to read,
                            explore and expand your knowledge.
                        </figcaption>

                    </figure>
                </section>

            </div>


            <!-- Sidebar -->
            <aside class="sidebar" id="about">

                <div class="sidebar-card welcome-card">
                    <span class="eyebrow">STUDENT SPACE</span>
                    <h2>Your next big idea starts with learning.</h2>
                    <p>
                        Stay curious, keep exploring and make every
                        study session count.
                    </p>
                    <a href="#resources">Discover more →</a>
                </div>


                <div class="sidebar-card">
                    <h3>📌 Study tips</h3>

                    <ul class="tips-list">
                        <li>Set a clear goal before studying.</li>
                        <li>Take short breaks between sessions.</li>
                        <li>Revise your notes regularly.</li>
                        <li>Practise instead of only memorizing.</li>
                        <li>Stay consistent with your schedule.</li>
                    </ul>
                </div>


                <div class="sidebar-card announcement">
                    <span class="category purple">ANNOUNCEMENT</span>
                    <h3>Welcome to NEXUS!</h3>
                    <p>
                        Our learning hub brings useful academic
                        resources together in one place.
                    </p>
                    <a href="#home">Back to top ↑</a>
                </div>


                <div class="sidebar-card quote-card">
                    <span>❝</span>
                    <p>
                        The beautiful thing about learning is that
                        nobody can take it away from you.
                    </p>
                    <small>— B.B. King</small>
                </div>

            </aside>

        </div>

    </main>


    <!-- Footer -->
    <footer class="footer">

        <div class="footer-main">

            <div class="footer-brand">

                <div class="logo">
                    <span class="logo-icon">N</span>
                    <div>
                        <h1>NEXUS</h1>
                        <p>STUDENT LEARNING HUB</p>
                    </div>
                </div>

                <p>
                    Learn something new every day.
                    Your journey towards knowledge starts here.
                </p>

            </div>


            <div class="footer-links">
                <h3>Explore</h3>
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Multimedia</a>
            </div>


            <div class="footer-links">
                <h3>Useful Websites</h3>
                <a href="https://www.w3schools.com/" target="_blank">W3Schools</a>
                <a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a>
                <a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a>
                <a href="https://scholar.google.com/" target="_blank">Google Scholar</a>
            </div>

        </div>


        <div class="footer-bottom">
            <p>© 2026 NEXUS Student Learning Hub. All rights reserved.</p>
            <p>Designed for curious minds ✦</p>
        </div>

    </footer>

</body>
</html>
