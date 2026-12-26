<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
$errors = [];

$title = '';
$description = '';
$alt_text = '';
$length_weeks = '';
$category_id = '';
$level_id = '';

$stmt = $pdo->prepare('SELECT * FROM categories ORDER BY category_name');
$stmt->execute();
$categories = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM levels ORDER BY level_name');
$stmt->execute();
$levels = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt_text = trim($_POST['alt_text'] ?? '');
    $length_weeks = trim($_POST['length_weeks'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $level_id = $_POST['level_id'] ?? '';

    if ($title === '') {
        $errors[] = 'Please enter a resource title.';
    }

    if ($description === '') {
        $errors[] = 'Please enter a description.';
    }

    if ($alt_text === '') {
        $errors[] = 'Please enter image alternative text.';
    }

    if (filter_var($length_weeks, FILTER_VALIDATE_INT) === false || (int)$length_weeks < 1) {
        $errors[] = 'Please enter a valid duration of at least one week.';
    }

    if (filter_var($category_id, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Please select a category.';
    }

    if (filter_var($level_id, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Please select a level.';
    }

    // Secure image upload validation
    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save the uploaded image
    if (!$errors && $mime !== null) {
        $uploadDirectory = __DIR__ . '/uploads/';

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = $uploadDirectory . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert resource into database
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO resources
                    (title, description, image, alt_text, length_weeks, category_id, level_id)
                VALUES
                    (:title, :description, :image, :alt_text, :length_weeks, :category_id, :level_id)
            ');

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt_text' => $alt_text,
                'length_weeks' => (int)$length_weeks,
                'category_id' => (int)$category_id,
                'level_id' => (int)$level_id
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource - SoloLearn</title>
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
    <h2>Add a New Resource</h2>
    <p>Complete the form below to add a learning resource.</p>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <p>
            <label for="title">Resource Title</label><br>
            <input type="text" id="title" name="title"
                   value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>

        <p>
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
        </p>

        <p>
            <label for="alt_text">Image Alternative Text</label><br>
            <input type="text" id="alt_text" name="alt_text"
                   value="<?= htmlspecialchars($alt_text, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>

        <p>
            <label for="length_weeks">Duration (weeks)</label><br>
            <input type="number" id="length_weeks" name="length_weeks"
                   min="1" value="<?= htmlspecialchars($length_weeks, ENT_QUOTES, 'UTF-8') ?>" required>
        </p>

        <p>
            <label for="category_id">Category</label><br>
            <select id="category_id" name="category_id" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['category_id'] ?>"
                        <?= $category_id == $category['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="level_id">Level</label><br>
            <select id="level_id" name="level_id" required>
                <option value="">Select Level</option>

                <?php foreach ($levels as $level): ?>
                    <option value="<?= (int)$level['level_id'] ?>"
                        <?= $level_id == $level['level_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level['level_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <button type="submit">Add Resource</button>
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
