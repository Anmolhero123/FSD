<?php
require_once 'connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, ImageURL FROM Course WHERE CourseID = ?'
);

$stmt->execute([$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $delete = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $delete->execute(['id' => $id]);

        // Delete associated uploaded image
        deleteCourseImage($record['ImageURL']);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'The course could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | NEXUS</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="logo">
        <span class="logo-icon">N</span>
        <div>
            <h1>NEXUS</h1>
            <p>STUDENT LEARNING HUB</p>
        </div>
    </div>

    <nav class="navigation">
        <a href="index.php">Home</a>
        <a href="index.php#courses">Courses</a>
    </nav>
</header>

<main class="content-section">

    <div class="section-heading">
        <div>
            <span class="eyebrow">NEXUS COURSE MANAGEMENT</span>
            <h2>Delete course</h2>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="sidebar-card">

        <p>
            Are you sure you want to delete
            <strong><?= e($record['CourseName']) ?></strong>?
        </p>

        <p>This action cannot be undone.</p>

        <form method="POST">

            <button type="submit" class="delete-button">
                Yes, Delete Course
            </button>

            <a href="index.php#courses">Cancel</a>

        </form>

    </div>

</main>

</body>
</html>
