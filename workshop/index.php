
<?php

// Load php file
require_once 'functions.php';

// Store courses in an array
$featuredCourses = [

    [
        "title" => "HTML Fundamentals",
        "description" => "Learn HTML and create your first web page.",
        "image" => "images/html.png",
        "alt" => "HTML code on a computer screen",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "CSS Styling Guide",
        "description" => "Learn CSS, Flexbox and Grid.",
        "image" => "images/css.png",
        "alt" => "CSS layout example",
        "category" => [
            "Name" => "Web Design",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "JavaScript Basics",
        "description" => "Learn JavaScript programming.",
        "image" => "images/javascript.png",
        "alt" => "JavaScript code",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "PHP Development",
        "description" => "Learn server-side PHP programming.",
        "image" => "images/php.png",
        "alt" => "PHP programming logo",
        "category" => [
            "Name" => "Backend Development",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ]

];


// Array filter
$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);


// Array map
$courseSummaries = getCourseSummaries(
    $featuredCourses
);


// Array reduce
$totalWeeks = getTotalWeeks(
    $featuredCourses
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillForge - Learn and Grow</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <div class="container header-inner">

            <h1 class="logo">Skill<span>Forge.</span></h1>

            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#media">Media</a></li>
                    <li><a href="#about">About</a></li>
                </ul>
            </nav>

            <a href="#courses" class="header-button">Start Learning</a>

        </div>
    </header>


    <!-- Welcome Section -->
    <main>

        <section class="hero" id="home">
            <div class="container hero-content">

                <div class="hero-text">
                    <p class="tagline">WELCOME TO SKILLFORGE</p>

                    <h2>Build Your Skills.<br>
                        <span>Shape Your Future.</span>
                    </h2>

                    <p>
                        Learn new skills, explore educational
                        resources and take your knowledge
                        to the next level.
                    </p>

                    <a href="#courses" class="primary-button">
                        Explore Courses →
                    </a>
                </div>

                
<figure class="hero-image">

    <img
        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
        alt="Students studying together">

    <figcaption>
        Students learning and sharing knowledge together.
    </figcaption>

</figure>


            </div>
        </section>


<!-- Main Content and Sidebar -->
<div class="container page-layout">

    <!-- Main Content -->
    <div class="main-content">

        <!-- Courses -->
        
<!-- Courses Section -->

<section class="section-block" id="courses">

    <p class="tagline">START LEARNING</p>

    <h2>Popular Courses</h2>

    <div class="course-grid">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="course-card">

                <img
                    src="<?= htmlspecialchars($course["image"]) ?>"
                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                >

                <div class="card-body">

                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p>
                        Category:
                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                    </p>

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>

                    <a href="#resources">Explore Course →</a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

  
<!-- Beginner Courses -->

<section class="section-block" id="beginner">

    <p class="tagline">START WITH THE BASICS</p>

    <h2>Beginner Courses</h2>

    <div class="course-grid">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="course-card">

                <div class="card-body">

                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($course["category"]["Length"]) ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

  
<!-- Course Summary -->

<section class="section-block" id="summary">

    <p class="tagline">YOUR LEARNING JOURNEY</p>

    <h2>Course at a Glance</h2>

    <div class="resource-grid">

        <article class="resource-card">

            <h3>📚 Course Summaries</h3>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </article>

        <article class="resource-card">

            <h3>⏳ Total Study Time</h3>

            <p>
                Total study time:
                <?= formatDuration($totalWeeks) ?>
            </p>

        </article>

    </div>

</section>



        <!-- Resources -->
        <section class="section-block" id="resources">

            <p class="tagline">STUDY SMARTER</p>
            <h2>Learning Resources</h2>

            <div class="resource-grid">

                <article class="resource-card">
                    <h3>📚 Study Notes</h3>
                    <p>Access useful study notes.</p>
                </article>

                <article class="resource-card">
                    <h3>📄 PDF Documents</h3>
                    <p>Explore learning documents.</p>
                </article>

                <article class="resource-card">
                    <h3>🎓 Tutorials</h3>
                    <p>Improve your knowledge.</p>
                </article>

            </div>
        </section>


        <!-- Media -->
        
<section class="container section" id="media">

    <p class="tagline">LEARN WITH MULTIMEDIA</p>

    <h2>Learning Media</h2>

    <div class="media-grid">

        <!-- Video Lesson -->
        <article class="media-card">

            <h3>🎬 Web Development Video</h3>

            <p>Learn the basics of web development.</p>

            <video controls>
                <source src="C:\Users\mrnic\Downloads\Wallpaper - Samurai Developer Desktop.jpg"
                        type="video/mp4">

            </video>

        </article>


        <!-- Audio Lesson -->
        <article class="media-card">

            <h3>🎧 Programming Audio</h3>

            <p>Listen to our programming lesson.</p>

            <audio controls>
                <source src="media/lesson-audio.mp3"
                        type="audio/mpeg">

        
            </audio>

        </article>

    </div>

</section>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar">

        <!-- Announcements -->
        <section class="sidebar-card welcome-card">

            <h2>📢 Announcements</h2>

            <p>Welcome to SkillForge!</p>
            <p>New learning resources are available.</p>

        </section>


        <!-- Upcoming Events -->
        <section class="sidebar-card">

            <h2>📅 Upcoming Events</h2>

            <ul>
                <li>HTML Workshop</li>
                <li>CSS Practice Session</li>
                <li>Programming Quiz</li>
            </ul>

        </section>


        <!-- Study Tips -->
        <section class="sidebar-card">

            <h2>💡 Study Tips</h2>

            <ul>
                <li>Study every day.</li>
                <li>Practice coding.</li>
                <li>Take short breaks.</li>
                <li>Complete your homework.</li>
            </ul>

        </section>


        <!-- Motivation -->
        <section class="sidebar-card quote-card">

            <h2>Daily Motivation</h2>

            <p>
                Small steps every day lead to big results.
            </p>

        </section>

    </aside>

</div>



        <!-- About -->
        <section class="about-section" id="about">
            <div class="container">
                <h2>About SkillForge</h2>

                <p>
                    SkillForge is a student learning platform
                    designed to make education accessible.
                    Our goal is to help students learn,
                    grow and develop new skills.
                </p>
            </div>
        </section>

    </main>


    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <h2>SkillForge.</h2>
            <p>Learn Skills. Build Your Future.</p>
            <p>© 2026 SkillForge. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
