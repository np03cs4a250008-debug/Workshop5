
<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM categories ORDER BY category_name');
$stmt->execute();
$categories = $stmt->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'resources.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '' && filter_var($filter, FILTER_VALIDATE_INT) !== false) {
    $where[] = 'resources.category_id = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM resources' . $whereSql
);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$perPage = 10;
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
$page = max(1, min($page, $totalPages));
$offset = ($page - 1) * $perPage;

$sql = '
    SELECT
        resources.resource_id,
        resources.title,
        resources.description,
        resources.image,
        resources.alt_text,
        resources.length_weeks,
        categories.category_name,
        levels.level_name
    FROM resources
    INNER JOIN categories
        ON resources.category_id = categories.category_id
    INNER JOIN levels
        ON resources.level_id = levels.level_id
    ' . $whereSql . '
    ORDER BY resources.resource_id DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$resources = $stmt->fetchAll();

// Beginner courses
$stmt = $pdo->prepare('
    SELECT
        resources.resource_id,
        resources.title,
        resources.description,
        resources.image,
        resources.alt_text,
        resources.length_weeks,
        categories.category_name,
        levels.level_name
    FROM resources
    INNER JOIN categories
        ON resources.category_id = categories.category_id
    INNER JOIN levels
        ON resources.level_id = levels.level_id
    WHERE levels.level_name = :level
');

$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// Total study time
$stmt = $pdo->prepare(
    'SELECT SUM(length_weeks) AS total_weeks FROM resources'
);
$stmt->execute();

$totalWeeks = $stmt->fetch()['total_weeks'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SoloLearn - Home</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <div class="nav">

        <div class="nav-title">
            <h1>SoloLearn</h1>
        </div>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact-section">Contact</a></li>
                <li><a href="add.php">Add Resource</a></li>
            </ul>
        </nav>

    </div>

</header>

<main>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-text">

            <p class="eyebrow">WELCOME TO SOLOLEARN</p>

            <h1>Learn New Skills and Explore Technology</h1>

            <p>
                Explore courses, develop your knowledge and improve
                your skills with SoloLearn.
            </p>

            <p>
                Discover learning resources in programming,
                web development, databases and more.
            </p>

        </div>

    </section>


    <!-- Available Courses -->
    <section id="courses">

        <h2>Available Courses</h2>

        <p>These are the courses you can currently enroll in:</p>

        <!-- Search and Category Filter -->
        <form method="get">

            <select name="filter">

                <option value="">All Categories</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int)$category['category_id'] ?>"
                        <?= $filter == $category['category_id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($category['category_name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <input
                type="text"
                name="q"
                placeholder="Search courses..."
                value="<?= htmlspecialchars($search) ?>">

            <button type="submit">Search</button>

            <a href="index.php">Reset</a>

        </form>


        <!-- Course Cards -->
        <div class="courses-container">

            <?php if (!$resources): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($resources as $resource): ?>

                <article class="card">

                    <?php if (!empty($resource['image'])): ?>

                        <figure>

                            <img
                                class="card-image"
                                src="uploads/<?= rawurlencode(basename($resource['image'])) ?>"
                                alt="<?= htmlspecialchars($resource['alt_text'] ?? '') ?>">

                            <figcaption>
                                <?= htmlspecialchars($resource['title']) ?>
                            </figcaption>

                        </figure>

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($resource['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($resource['description']) ?>
                    </p>

                    <p>
                        Category:
                        <?= htmlspecialchars($resource['category_name']) ?>
                    </p>

                    <p>
                        Level:
                        <?= htmlspecialchars($resource['level_name']) ?>
                    </p>

                    <p>
                        Duration:
                        <?= (int)$resource['length_weeks'] ?> weeks
                    </p>

                    <p>
                        <a href="edit.php?id=<?= (int)$resource['resource_id'] ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?= (int)$resource['resource_id'] ?>">
                            Delete
                        </a>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>


        <!-- Pagination -->
        <p>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <?php
                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }
                ?>

                <a href="index.php?<?= htmlspecialchars(http_build_query($linkParams)) ?>">
                    <?= $i ?>
                </a>

            <?php endfor; ?>

        </p>

    </section>


    <!-- Beginner Courses -->
    <section id="courses">

        <h2>Beginner Courses</h2>

        <p>Courses that are a great place to start:</p>

        <div class="courses-container">

            <?php if (!$beginnerCourses): ?>

                <p>No beginner courses found.</p>

            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="card">

                    <?php if (!empty($course['image'])): ?>

                        <figure>

                            <img
                                class="card-image"
                                src="uploads/<?= rawurlencode(basename($course['image'])) ?>"
                                alt="<?= htmlspecialchars($course['alt_text'] ?? '') ?>">

                            <figcaption>
                                <?= htmlspecialchars($course['title']) ?>
                            </figcaption>

                        </figure>

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($course['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['description']) ?>
                    </p>

                    <p>
                        <?= (int)$course['length_weeks'] ?> weeks
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Course Summary -->
    <section id="courses">

        <h2>Course at a Glance</h2>

        <div class="courses-container">

            <article class="card">

                <h3>Total Courses</h3>

                <p><?= $totalRecords ?></p>

            </article>

            <article class="card">

                <h3>Total Study Time</h3>

                <p><?= (int)$totalWeeks ?> weeks</p>

            </article>

        </div>

    </section>


    <!-- Audio Lectures -->
    <section id="audio-lectures">

        <h2>Audio Lectures</h2>

        <p>Listen to lectures and improve your knowledge on the go.</p>

        <div class="courses-container">

            <article class="card audio-card">

                <h3>Introduction to Java</h3>

                <p>
                    Learn Java programming fundamentals and basic concepts.
                </p>

                <audio controls>
                    <source src="java.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>

            </article>

            <article class="card audio-card">

                <h3>Database Management</h3>

                <p>
                    Understand databases, SQL and data organisation.
                </p>

                <audio controls>
                    <source src="db.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>

            </article>

        </div>

    </section>


    <!-- About Section -->
    <section id="about">

        <h2>About SoloLearn</h2>

        <p>
            SoloLearn is a learning website for students who want
            to learn new skills and explore technology.
        </p>

        <p>
            Our aim is to make learning easier and more accessible
            through useful educational resources.
        </p>

    </section>


    <!-- Contact Section -->
    <section id="contact-section">

        <h2>Contact Us</h2>

        <p>Follow us on social media to stay updated.</p>

        <div class="social-links">

            <a href="#">Facebook</a>

            <a href="#">Instagram</a>

        </div>

    </section>

</main>


<!-- Footer -->
<footer>

    <h2>SoloLearn</h2>

    <p>Learn new skills and explore technology with us.</p>

    <div class="footer-links">

        <a href="index.php">Home</a>

        <a href="courses.php">Courses</a>

        <a href="#about">About</a>

        <a href="#contact-section">Contact</a>

    </div>

    <p class="copyright">
        © 2026 SoloLearn. All Rights Reserved.
    </p>

</footer>

</body>
</html>
