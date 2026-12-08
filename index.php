<?php
require_once 'functions.php';
require_once 'functions.php'; // require_once prevents loading the file twice.

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create attractive and responsive websites.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "Cybersecurity",
        "description" => "Learn about network security, ethical hacking and protecting information online.",
        "image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600",
        "alt" => "Cybersecurity technology",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.cybersecurity.gov/"
    ],
    [
        "title" => "Programming",
        "description" => "Develop programming knowledge and improve your problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Computer science learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.w3schools.com/java/"
    ]
];

// Task 3: Use the reusable functions from functions.php.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduVault - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>EduVault</h1>
        <p>Your Gateway to Knowledge</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <main>
        <section id="home" class="hero">
            <div>
                <h2>Learn Today, Lead Tomorrow!</h2>
                <p>
                    Welcome to EduVault. Explore educational resources,
                    programming tutorials, technology courses and
                    useful study materials in one place.
                </p>
                <a href="#courses" class="btn">Explore Courses</a>
            </div>

            <figure>
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800"
                     alt="Student learning using a laptop">
                <figcaption>Learning opens the door to success.</figcaption>
            </figure>
        </section>

        <!-- Task 2: Display all courses using foreach. -->
        <section id="courses" class="section">
            <h2>Popular Courses</h2>
            <p class="description">
                Discover courses and improve your technical skills.
            </p>

            <div class="course-container">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="card">
                        <img src="<?php echo htmlspecialchars($course["image"]); ?>"
                             alt="<?php echo htmlspecialchars($course["alt"]); ?>">

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>
                        <p><?php echo htmlspecialchars($course["description"]); ?></p>
                        <p>Level: <?php echo htmlspecialchars($course["category"]["Level"]); ?></p>
                        <p>Duration: <?php echo htmlspecialchars($course["category"]["Length"]); ?></p>
                        <a href="<?php echo htmlspecialchars($course["link"]); ?>" target="_blank" rel="noopener noreferrer">
                            Learn more
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Task 3.1: Display only beginner courses. -->
        <section class="section">
            <h2>Beginner Courses</h2>
            <div class="course-container">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="card">
                        <img src="<?php echo htmlspecialchars($course["image"]); ?>"
                             alt="<?php echo htmlspecialchars($course["alt"]); ?>">

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>
                        <p><?php echo htmlspecialchars($course["description"]); ?></p>
                        <p>Level: <?php echo htmlspecialchars($course["category"]["Level"]); ?></p>
                        <p>Duration: <?php echo htmlspecialchars($course["category"]["Length"]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Task 3.2: Show each course title and length. -->
        <section class="section">
            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?php echo htmlspecialchars($summary); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Task 3.3: Show the total study time. -->
        <section class="section">
            <h2>Total Study Time</h2>
            <p>Total study time: <?php echo $totalWeeks; ?> weeks</p>
        </section>

        <section id="resources" class="section">
            <h2>Study Resources</h2>

            <div class="resource-container">
                <article class="resource-card">
                    <h3>Programming Notes</h3>
                    <ul>
                        <li>Introduction to Java</li>
                        <li>Python Fundamentals</li>
                        <li>Object-Oriented Programming</li>
                        <li>HTML and CSS Basics</li>
                    </ul>
                </article>

                <article class="resource-card">
                    <h3>Computer Science</h3>
                    <ul>
                        <li>Computer Networks</li>
                        <li>Database Management</li>
                        <li>Operating Systems</li>
                        <li>Data Structures</li>
                    </ul>
                </article>

                <article class="resource-card">
                    <h3>Useful Websites</h3>
                    <ul>
                        <li><a href="https://www.w3schools.com/">W3Schools</a></li>
                        <li><a href="https://www.geeksforgeeks.org/">GeeksforGeeks</a></li>
                        <li><a href="https://www.freecodecamp.org/">FreeCodeCamp</a></li>
                        <li><a href="https://developer.mozilla.org/">MDN Web Docs</a></li>
                    </ul>
                </article>
            </div>
        </section>

        <section id="media" class="section">
            <h2>Multimedia Learning</h2>

            <div class="media-container">
                <article class="media-card">
                    <h3>Educational Video</h3>
                    <p>Watch this sample video.</p>
                    <video controls width="100%" preload="metadata"
                           aria-label="Today's Classroom - Elko Middle School">
                        <source src="Teacher Teaching the Students Inside a Classroom - Free Stock Videos.mp4"
                                type="video/mp4">
                        Your browser does not support video.
                    </video>
                </article>

                <article class="media-card">
                    <h3>Audio Learning</h3>
                    <p>Listen to an educational audio lesson.</p>
                    <audio controls>
                        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </article>
            </div>
        </section>

        <section class="section announcements">
            <h2>Latest Announcements</h2>
            <article>
                <h3>Web Development Workshop</h3>
                <p>Students are encouraged to practise HTML and CSS regularly.</p>
            </article>
            <article>
                <h3>Cybersecurity Awareness</h3>
                <p>Learn how to protect your personal information online.</p>
            </article>
        </section>

        <aside id="about">
            <h2>Study Tips</h2>
            <ul>
                <li>Study regularly.</li>
                <li>Practise coding every day.</li>
                <li>Take short breaks.</li>
                <li>Revise your notes.</li>
                <li>Complete assignments on time.</li>
            </ul>

            <h3>Daily Learning Goal</h3>
            <p>Spend at least one hour learning something new every day.</p>
        </aside>
    </main>

    <footer>
        <h2>EduVault</h2>
        <p>Your Gateway to Knowledge and Learning.</p>
        <p>© 2026 EduVault. All Rights Reserved.</p>
        <p>Created by Computer Science Students.</p>
    </footer>

</body>
</html>
