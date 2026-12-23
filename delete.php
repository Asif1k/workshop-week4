<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, Image FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['Image'])) {
            $path = __DIR__ . '/uploads/' . basename($record['Image']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - StudyNest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

    <form method="post">
        <button type="submit" class="btn">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
