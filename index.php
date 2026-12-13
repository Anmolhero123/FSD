<?php
  require_once 'functions.php';
  require_once 'functions.php'; // second call: no error, because of require_once

  // Repeated card layout stored as data: each course is its own array
  $featuredCourses = [
    [
      "title" => "Computer Science",
      "description" => "Understand computers, programming and the technology around us.",
      "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80",
      "alt" => "Computer circuit board and electronic components",
      "link" => "https://www.geeksforgeeks.org/",
      "category" => [
        "Name" => "TECHNOLOGY",
        "Color" => "blue",
        "Level" => "Beginner",
        "Length" => 6
      ]
    ],
    [
      "title" => "Science & Research",
      "description" => "Explore scientific concepts and discover how the world works.",
      "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80",
      "alt" => "Digital globe representing science and technology",
      "link" => "https://www.khanacademy.org/",
      "category" => [
        "Name" => "SCIENCE",
        "Color" => "purple",
        "Level" => "Intermediate",
        "Length" => 8
      ]
    ],
    [
      "title" => "Business Studies",
      "description" => "Learn about management, economics and entrepreneurship.",
      "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80",
      "alt" => "Notebook and documents arranged on a study desk",
      "link" => "https://www.coursera.org/",
      "category" => [
        "Name" => "BUSINESS",
        "Color" => "orange",
        "Level" => "Beginner",
        "Length" => 5
      ]
    ]
  ];

  // Function calls (the logic lives in functions.php)
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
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


        <!-- Main Layout: Content + Sidebar -->
        <div class="page-layout">

            <div class="main-content">

                <!-- Courses (printed with foreach) -->
                <section id="courses" class="content-section">
                    <div class="section-heading">
                        <div>
                            <span class="eyebrow">WHAT TO LEARN</span>
                            <h2>Explore subjects</h2>
                            <p>Find something interesting and start learning.</p>
                        </div>
                        <a href="#resources" class="view-link">View all →</a>
                    </div>

                    <div class="course-grid">
                        <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                            <div class="course-info">
                                <span class="category <?= $course["category"]["Color"] ?>"><?= $course["category"]["Name"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <a href="<?= $course["link"] ?>" target="_blank">Start learning ↗</a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>


                <!-- Beginner Courses (array_filter via getCoursesByLevel) -->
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
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                            <div class="course-info">
                                <span class="category <?= $course["category"]["Color"] ?>"><?= $course["category"]["Name"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <a href="<?= $course["link"] ?>" target="_blank">Start learning ↗</a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>


                <!-- Course at a glance (array_map) + Total study time (array_reduce) -->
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
                                <li><?= $summary ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php echo "<p style=\"margin-top:15px;color:var(--blue);font-size:13px;\">Total study time: " . $totalWeeks . " weeks</p>"; ?>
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


                <!-- Featured Image and Study Tip -->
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