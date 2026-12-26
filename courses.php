<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Introduction to Java",
      "description" => "Learn Java programming fundamentals, object-oriented programming, and build simple applications through video lectures and exercises.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRqt2W2nhr2_FbnEgqREFDCQipT2XsqTRaLDBtzUoqODmeBZkvSmUWWwt5C&s=10",
      "alt" => "Java logo",
      "caption" => "Java Programming Logo",
      "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
      "title" => "Database Management",
      "description" => "Learn SQL, database design, data organisation, and how to create, manage, and retrieve information from databases.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREhPu4UXkiyFFW8ERMZjf-MqpXV5drjIZiUA12GeyB6Q&s=10",
      "alt" => "Database illustration",
      "caption" => "Database Management Illustration",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
      "title" => "Game Development",
      "description" => "Learn how to create 3D games using Unity Engine.",
      "image" => "https://300mind.studio/wp-content/uploads/2023/07/unity-game-engine-1024x614-1.webp",
      "alt" => "Unity game engine",
      "caption" => "Unity Game Development Engine",
      "category" => ["Level" => "Beginner", "Length" => "10 weeks"]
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
  <title>SoloLearn - Courses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav class="nav">
      <div class="nav-logo"><img src="https://cdn.dribbble.com/userupload/10668229/file/original-3171b1e0f42709a8a5d9fb27fe295cec.png?crop=225x0-1665x1080" alt="Website Logo"></div>
      <div class="nav-title"><h1>SoloLearn</h1></div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section id="courses">
      <h2>Available Courses</h2>
      <p>These are the courses you can currently enroll in:</p>
      <div class="courses-container">
        <?php foreach ($featuredCourses as $course): ?>
          <div class="card">
            <figure>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-image">
              <figcaption><?= $course["caption"] ?></figcaption>
            </figure>
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="beginner-courses" style="padding:50px 3%;text-align:center">
      <h2>Beginner Courses</h2>
      <p>Courses that are a great place to start:</p>
      <div class="courses-container">
        <?php foreach ($beginnerCourses as $course): ?>
          <div class="card">
            <figure>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-image">
              <figcaption><?= $course["caption"] ?></figcaption>
            </figure>
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="course-summary" style="padding:50px 3%;text-align:center;background-color:#E8DDC8">
      <h2>Course at a glance</h2>
      <ul style="list-style:none;margin:20px 0">
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    <section id="audio-lectures">
      <h2>Audio Lectures</h2>
      <p>Listen to lectures and improve your knowledge on the go.</p>
      <div class="courses-container">
        <div class="card audio-card"><h3>Introduction to Java</h3><p>Learn Java programming fundamentals and basic concepts.</p><audio controls><source src="java.mp3" type="audio/mpeg"></audio></div>
        <div class="card audio-card"><h3>Database Management</h3><p>Understand databases, SQL and data organisation.</p><audio controls><source src="db.mp3" type="audio/mpeg"></audio></div>
        <div class="card audio-card"><h3>Web Development</h3><p>Learn HTML, CSS and the fundamentals of website development.</p><audio controls><source src="unity.mp3" type="audio/mpeg"></audio></div>
      </div>
    </section>
  </main>

  <footer>
    <h2>SoloLearn</h2><p>Learn new skills and explore technology with us.</p>
    <div class="footer-links"><a href="index.php">Home</a><a href="courses.php">Courses</a><a href="about.php">About</a><a href="contact.php">Contact</a></div>
    <p class="copyright">&copy; 2026 Lily Thapa. All Rights Reserved.</p>
  </footer>
</body>
</html>
