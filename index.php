```php
<?php
require 'session_config.php';
require_once __DIR__ . '/functions.php';


$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn the basics of creating websites using HTML and CSS.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Computer Science",
        "description" => "Understand how computers work and explore programming.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Computer science",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Study Skills",
        "description" => "Find simple ways to manage your time and organise your studies.",
        "image" => "https://images.unsplash.com/photo-1509062522246-3755977927d7",
        "alt" => "Study skills",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ]

];

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySphere - Learning Made Easier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>StudySphere</h2>
        <nav>
            <a href="#home">Home</a>
            <a href="#resources">Resources</a>
            <a href="#courses">Courses</a>
            <a href="#materials">Materials</a>
            <a href="#media">Media</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <section class="hero" id="home">
        <div>
            <h1>Make Learning a Part of Every Day</h1>
            <p>
                Welcome to StudySphere! This is a place where students
                can find useful learning resources, explore different
                subjects and learn new things at their own pace.
            </p>
            <a href="#resources" class="btn">Explore Resources</a>
        </div>

        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173"
             alt="Student studying at a desk">
    </section>

    <section id="resources">
        <h2>Explore Learning Resources</h2>

        <div class="container">

            <article class="card">
                <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4"
                     alt="Programming">
                <h3>Programming</h3>
                <p>Get started with HTML, CSS, Java and Python.</p>
            </article>

            <article class="card">
                <img src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb"
                     alt="Mathematics">
                <h3>Mathematics</h3>
                <p>Practise maths and understand difficult topics step by step.</p>
            </article>

            <article class="card">
                <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d"
                     alt="Science">
                <h3>Science</h3>
                <p>Learn about science, experiments and how things work.</p>
            </article>

            <article class="card">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a"
                     alt="Academic writing">
                <h3>Academic Skills</h3>
                <p>Work on your writing, presentations and communication.</p>
            </article>

        </div>
    </section>

    <section id="courses">
        <h2>Courses to Get You Started</h2>

        <div class="container">

            <?php foreach ($featuredCourses as $course): ?>

                <article class="card">
                    <img src="<?= htmlspecialchars($course['image']) ?>"
                         alt="<?= htmlspecialchars($course['alt']) ?>">

                    <h3><?= htmlspecialchars($course['title']) ?></h3>

                    <p><?= htmlspecialchars($course['description']) ?></p>

                    <p>Level: <?= htmlspecialchars($course['category']['Level']) ?></p>

                    <p>Duration: <?= htmlspecialchars($course['category']['Length']) ?></p>
                </article>

            <?php endforeach; ?>

        </div>
    </section>

    <section id="course-summary">
        <h2>Course at a Glance</h2>

        <div class="materials">
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section id="total-time">
        <h2>Total Study Time</h2>

        <div class="materials">
            <p>
                Total study time:
                <strong><?= $totalWeeks ?> weeks</strong>
            </p>
        </div>
    </section>

    <section id="materials">
        <h2>Useful Study Materials</h2>

        <div class="materials">
            <p>
                Programming Notes -
                <a href="https://www.w3schools.com/" target="_blank">Visit W3Schools</a>
            </p>

            <p>
                HTML and CSS Tutorials -
                <a href="https://developer.mozilla.org/en-US/docs/Web" target="_blank">Learn on MDN</a>
            </p>

            <p>
                Computer Science Resources -
                <a href="https://www.geeksforgeeks.org/" target="_blank">Explore GeeksforGeeks</a>
            </p>
        </div>
    </section>

    <section id="media">
        <h2>Learn Through Video and Audio</h2>

        <div class="container">

            <article class="card">
                <h3>Educational Videos</h3>
                <p>Sometimes watching a video makes a topic easier to understand.</p>

                <video controls width="100%">
                    <source src="./learning.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>
            </article>

            <article class="card">
                <h3>Learning Audio</h3>
                <p>Listen to audio while studying or taking a short break.</p>

                <audio controls>
                    <source src="./learning.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </article>

        </div>
    </section>

    <section id="about">
        <h2>A Little About StudySphere</h2>

        <p>
            Studying becomes easier when useful resources are all in one place.
            StudySphere brings together different subjects, tutorials and
            learning materials to help students with their everyday studies.
        </p>

        <ul>
            <li>Find useful study notes and tutorials</li>
            <li>Explore different subjects</li>
            <li>Watch educational videos</li>
            <li>Listen to learning audio</li>
        </ul>
    </section>

    <footer id="contact">
        <h2>StudySphere</h2>
        <p>A simple place to learn, explore and grow.</p>
        <p>2026 StudySphere. All Rights Reserved.</p>
    </footer>

</body>
</html>
```