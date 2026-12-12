<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and basic website development.",
        "image" => "images/study.jpg",
        "alt" => "Student studying books",
        "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
        "title" => "Computer Science",
        "description" => "Understand computers and basic programming.",
        "image" => "images/computer.jpg",
        "alt" => "Computer used for learning",
        "category" => ["Level" => "Beginner", "Length" => 5]
    ],
    [
        "title" => "General Studies",
        "description" => "Improve your knowledge with useful study materials.",
        "image" => "images/books.jpg",
        "alt" => "Books for academic learning",
        "category" => ["Level" => "Intermediate", "Length" => 4]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KitaabHub - Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>KitaabHub</h1>
        <p>Your Learning Journey Starts Here</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#contact">Contact</a>
    </nav>

    <!-- Main Content -->
    <main id="home">

        <section class="welcome">
            <h2>Welcome to KitaabHub</h2>
            <p>
                StudyHub is a simple learning platform where students
                can find study materials, online courses, tutorials
                and useful educational resources.
            </p>
        </section>

        <!-- Courses Section -->
        <section id="courses">
            <h2>Our Courses</h2>

            <div class="course-container">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course">
                        <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                        <p>Length: <?= formatDuration($course["category"]["Length"]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="beginner-courses">
            <h2>Beginner Courses</h2>
            <div class="course-container">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="course-glance">
            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total study time:</strong> <?= $totalWeeks ?> weeks</p>
        </section>

        <!-- Resources Section -->
        <section id="resources">
            <h2>Learning Resources</h2>

            <ul>
                <li><a href="https://www.w3schools.com/html/">HTML Tutorials</a></li>
                <li><a href="https://www.w3schools.com/css/">CSS Tutorials</a></li>
                <li><a href="https://www.w3schools.com/">Programming Tutorials</a></li>
                <li><a href="https://www.khanacademy.org/">Online Learning</a></li>
            </ul>

            <figure>
                <img src="images/materials.jpg" alt="Books and learning materials">
                <figcaption>Learning helps us build a better future.</figcaption>
            </figure>
        </section>

        <!-- Multimedia Section -->
        <section id="media">
            <h2>Educational Multimedia</h2>

            <h3>Learning Video</h3>

            <video controls width="100%">
        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                type="video/mp4">
        Your browser does not support video.
    </video>

            <h3>Funny Laughing Audio 😂</h3>

            <audio controls>
                <source src="audio/marker.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>
        </section>

        <!-- Sidebar -->
        <aside>
            <h2>Study Tips</h2>
            <ul>
                <li>Make a daily study schedule.</li>
                <li>Take short breaks.</li>
                <li>Practice regularly.</li>
                <li>Read books and notes.</li>
                <li>Stay focused on your goals.</li>
            </ul>

            <h3>Announcements</h3>
            <p>New learning materials are available. Visit our resources section!</p>
        </aside>

    </main>

    <!-- Footer -->
    <footer id="contact">
        <p>&copy; 2026 KitaabHub. All Rights Reserved.</p>
        <p>Contact: kitaabhub@example.com</p>
    </footer>

</body>
</html>
