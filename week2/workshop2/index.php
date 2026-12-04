<?php
require_once "functions.php";

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and build your own websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",
        "alt" => "Computer and technology learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => 4
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Understand programming concepts and coding basics.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Study Skills",
        "description" => "Improve your time management and study habits.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=500",
        "alt" => "Student studying and taking notes",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 2
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>LearnHub</h1>
    <p>Your Gateway to Knowledge</p>

    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#about">About</a></li>
        </ul>
    </nav>
</header>

<main id="home">

    <section class="welcome">
        <h2>Welcome to LearnHub!</h2>
        <p>
            Learn new skills, explore educational resources, and improve your
            knowledge with our free learning platform.
        </p>
        <a href="#courses" class="btn">Explore Courses</a>
    </section>

    <section id="courses">
        <h2>Popular Courses</h2>

        <div class="course-container">
            <?php foreach ($featuredCourses as $course): ?>
                <article class="course-card">
                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                    <p>
                        Level:
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </p>

                    <p>
                        Duration:
                        <?= htmlspecialchars(
                            formatDuration((int) $course["category"]["Length"])
                        ) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>

        <div class="resource-container">
            <article class="resource-card">
                <h3>Study Notes</h3>
                <p>Access useful notes and learning materials.</p>
                <a href="https://www.geeksforgeeks.org/">Explore Notes</a>
            </article>

            <article class="resource-card">
                <h3>Online Tutorials</h3>
                <p>Learn different subjects through online tutorials.</p>
                <a href="https://www.w3schools.com/">View Tutorials</a>
            </article>

            <article class="resource-card">
                <h3>Free Courses</h3>
                <p>Discover free courses to develop new skills.</p>
                <a href="https://www.coursera.org/">Explore Courses</a>
            </article>
        </div>
    </section>

    <section class="study-section">
        <h2>Study and Learn Anywhere</h2>

        <figure>
            <img
                src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=900"
                alt="Books and study materials arranged on a table"
            >
            <figcaption>
                Reading and continuous learning help build a better future.
            </figcaption>
        </figure>
    </section>

    <section id="media">
        <h2>Multimedia Learning</h2>

        <div class="media-container">
            <article class="media-card">
                <h3>Educational Video</h3>
                <p>Watch this video to learn more.</p>

                <video controls width="100%">
                    <source
                        src="https://www.w3schools.com/html/mov_bbb.mp4"
                        type="video/mp4"
                    >
                    Your browser does not support video.
                </video>
            </article>

            <article class="media-card">
                <h3>Educational Audio</h3>
                <p>Listen to an audio learning sample.</p>

                <audio controls>
                    <source
                        src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                        type="audio/mpeg"
                    >
                    Your browser does not support audio.
                </audio>
            </article>
        </div>
    </section>

    <section id="course-summary">
        <h2>Beginner Courses</h2>

        <ul>
            <?php foreach ($beginnerCourses as $course): ?>
                <li><?= htmlspecialchars($course["title"]) ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Course Summaries</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>

        <p>
            Total course duration:
            <?= htmlspecialchars((string) $totalWeeks) ?> weeks
        </p>
    </section>

</main>

<aside id="about">
    <h2>Study Tips</h2>

    <ul>
        <li>Make a daily study schedule.</li>
        <li>Take regular short breaks.</li>
        <li>Practice what you learn.</li>
        <li>Read books and articles.</li>
        <li>Avoid distractions while studying.</li>
    </ul>

    <h3>Announcements</h3>
    <p>
        Welcome to LearnHub! Start exploring our free learning resources today.
    </p>
</aside>

<footer>
    <p>&copy; 2026 LearnHub. All Rights Reserved.</p>
    <p>Designed for Student Learning</p>
</footer>

</body>
</html>