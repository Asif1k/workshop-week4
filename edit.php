<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, Image, ImageAlt, LevelID, DurationWeeks
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
$stmt->execute();
$levels = $stmt->fetchAll();
$levelIds = array_map('intval', array_column($levels, 'LevelID'));

$errors = [];
$title       = $record['Title'];
$description = $record['Description'];
$imageAlt    = $record['ImageAlt'];
$levelId     = $record['LevelID'];
$weeks       = $record['DurationWeeks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt    = trim($_POST['image_alt'] ?? '');
    $levelId     = trim($_POST['level_id'] ?? '');
    $weeks       = trim($_POST['weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 120) {
        $errors[] = 'Title is required (maximum 120 characters).';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (mb_strlen($imageAlt) > 255) {
        $errors[] = 'Image description is too long (maximum 255 characters).';
    }
    if (!in_array((int) $levelId, $levelIds, true)) {
        $errors[] = 'Choose a level.';
    }
    $options = ['options' => ['min_range' => 1, 'max_range' => 255]];
    if (filter_var($weeks, FILTER_VALIDATE_INT, $options) === false) {
        $errors[] = 'Duration must be a whole number from 1 to 255.';
    }

    // ---- secure image upload ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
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

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description,
                     Image = COALESCE(:image, Image), ImageAlt = :alt,
                     LevelID = :level, DurationWeeks = :weeks
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $imageAlt,
                'level'       => (int) $levelId,
                'weeks'       => (int) $weeks,
                'id'          => $id,
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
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
    <title>Edit Course - StudyNest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h2>Edit Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <p><label for="title">Title</label><br>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"></p>

        <p><label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea></p>

        <?php if (!empty($record['Image'])): ?>
            <p>Current image:<br>
                <img src="uploads/<?= rawurlencode(basename($record['Image'])) ?>"
                    alt="" style="max-width:150px"><br>
                <small>Choose a new file below to replace it.</small></p>
        <?php endif; ?>

        <p><label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
            <input type="file" id="file" name="file"
                accept="image/jpeg,image/png,image/webp"></p>

        <p><label for="image_alt">Image description (optional)</label><br>
            <input type="text" id="image_alt" name="image_alt" value="<?= htmlspecialchars($imageAlt) ?>"></p>

        <p><label for="level_id">Level</label><br>
            <select id="level_id" name="level_id">
                <option value="">Choose a level</option>
                <?php foreach ($levels as $level): ?>
                    <option value="<?= (int) $level['LevelID'] ?>"
                        <?= (int) $levelId === (int) $level['LevelID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level['LevelName']) ?>
                    </option>
                <?php endforeach; ?>
            </select></p>

        <p><label for="weeks">Duration in weeks</label><br>
            <input type="number" id="weeks" name="weeks" min="1" max="255" value="<?= htmlspecialchars((string) $weeks) ?>"></p>

        <button type="submit" class="btn">Save changes</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
