<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM resources WHERE resource_id = :id'
        );

        $stmt->execute(['id' => $id]);

        // Remove the image after deleting the database record
        if (!empty($resource['image'])) {
            $path = __DIR__ . '/uploads/' . basename($resource['image']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'The resource could not be deleted. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - SoloLearn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="branding">
        <h1>SoloLearn</h1>
        <p>Learn new skills and explore technology with us.</p>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="add.php">Add Resource</a></li>
        </ul>
    </nav>
</header>

<div class="container">
<main>

<section>
    <h2>Delete Resource</h2>

    <p>Are you sure you want to delete this resource?</p>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <article class="card">

        <?php if (!empty($resource['image'])): ?>
            <img
                src="uploads/<?= rawurlencode(basename($resource['image'])) ?>"
                alt="<?= htmlspecialchars($resource['alt_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                style="max-width: 200px;">
        <?php endif; ?>

        <h3><?= htmlspecialchars($resource['title'], ENT_QUOTES, 'UTF-8') ?></h3>

        <p><?= htmlspecialchars($resource['description'], ENT_QUOTES, 'UTF-8') ?></p>

        <p>
            Duration:
            <?= (int)$resource['length_weeks'] ?> weeks
        </p>

    </article>

    <form method="post">
        <button type="submit">Yes, Delete Resource</button>
        <a href="index.php">Cancel</a>
        <a href="logout.php">Logout</a>
    </form>

</section>

</main>
</div>

<footer>
    <p class="copyright">© 2026. All Rights Reserved.</p>
</footer>

</body>
</html>
