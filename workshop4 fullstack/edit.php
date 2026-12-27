<?php
require_once 'connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing course
$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = ?');
$stmt->execute([$id]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Course not found.');
}

$errors = [];

$departmentID = $record['DepartmentID'];
$courseName = $record['CourseName'];
$description = $record['Description'];
$level = $record['Level'];
$durationWeeks = $record['DurationWeeks'];
$imageAlt = $record['ImageAlt'];
$courseLink = $record['CourseLink'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $departmentID = trim($_POST['DepartmentID'] ?? '');
    $courseName = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $level = $_POST['Level'] ?? '';
    $durationWeeks = trim($_POST['DurationWeeks'] ?? '');
    $imageAlt = trim($_POST['ImageAlt'] ?? '');
    $courseLink = trim($_POST['CourseLink'] ?? '');

    // Validate Department ID
    $validDepartmentID = filter_var($departmentID, FILTER_VALIDATE_INT);

    if ($validDepartmentID === false || $validDepartmentID < 1) {
        $errors[] = 'Enter a valid Department ID.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Department WHERE DepartmentID = ?'
        );
        $check->execute([$validDepartmentID]);

        if ($check->fetchColumn() == 0) {
            $errors[] = 'This Department ID does not exist.';
        }
    }

    // Validate course name
    if ($courseName === '') {
        $errors[] = 'Course name is required.';
    } elseif (strlen($courseName) > 255) {
        $errors[] = 'Course name is too long.';
    }

    // Validate level
    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Select a valid course level.';
    }

    // Validate duration
    $validDuration = filter_var($durationWeeks, FILTER_VALIDATE_INT);

    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Duration must be a whole number greater than zero.';
    }

    // Validate URL
    if ($courseLink !== '' && !filter_var($courseLink, FILTER_VALIDATE_URL)) {
        $errors[] = 'Enter a valid course URL.';
    }

    // Upload optional replacement image
    $newImage = null;

    if (isset($_FILES['file'])) {
        $newImage = uploadCourseImage($_FILES['file'], $errors);
    }

    if (empty($errors)) {

        try {

            $sql = "
                UPDATE Course
                SET
                    DepartmentID = :departmentID,
                    CourseName = :courseName,
                    Description = :description,
                    Level = :level,
                    DurationWeeks = :durationWeeks,
                    ImageURL = COALESCE(:image, ImageURL),
                    ImageAlt = :imageAlt,
                    CourseLink = :courseLink
                WHERE CourseID = :id
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'departmentID' => $validDepartmentID,
                'courseName' => $courseName,
                'description' => $description,
                'level' => $level,
                'durationWeeks' => $validDuration,
                'image' => $newImage,
                'imageAlt' => $imageAlt,
                'courseLink' => $courseLink,
                'id' => $id
            ]);

            // Remove old image only after successful update
            if ($newImage !== null) {
                deleteCourseImage($record['ImageURL']);
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove replacement image if update fails
            if ($newImage !== null) {
                deleteCourseImage($newImage);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Check your database fields.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | NEXUS</title>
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
        <a href="index.php#resources">Resources</a>
        <a href="index.php#media">Media</a>
        <a href="index.php#about">About</a>
    </nav>
</header>

<main class="content-section">

    <div class="section-heading">
        <div>
            <span class="eyebrow">NEXUS COURSE MANAGEMENT</span>
            <h2>Edit course</h2>
            <p>Update the course details below.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($record['ImageURL'])): ?>
        <p>Current image:</p>
        <img
            src="<?= e(courseImagePath($record['ImageURL'])) ?>"
            alt="<?= e($record['ImageAlt'] ?? '') ?>"
            style="max-width:220px; border-radius:10px;">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="DepartmentID">Department ID</label>
        <input
            type="number"
            name="DepartmentID"
            id="DepartmentID"
            value="<?= e($departmentID) ?>"
            required>

        <label for="CourseName">Course Name</label>
        <input
            type="text"
            name="CourseName"
            id="CourseName"
            maxlength="255"
            value="<?= e($courseName) ?>"
            required>

        <label for="Description">Description</label>
        <textarea
            name="Description"
            id="Description"
            rows="4"><?= e($description) ?></textarea>

        <label for="Level">Level</label>
        <select name="Level" id="Level" required>
            <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
        </select>

        <label for="DurationWeeks">Duration (weeks)</label>
        <input
            type="number"
            name="DurationWeeks"
            id="DurationWeeks"
            min="1"
            value="<?= e($durationWeeks) ?>"
            required>

        <label for="file">Replace Image (optional, maximum 2 MB)</label>
        <input
            type="file"
            name="file"
            id="file"
            accept="image/jpeg,image/png,image/webp">

        <label for="ImageAlt">Image Alt Text</label>
        <input
            type="text"
            name="ImageAlt"
            id="ImageAlt"
            value="<?= e($imageAlt) ?>">

        <label for="CourseLink">Course Link</label>
        <input
            type="url"
            name="CourseLink"
            id="CourseLink"
            value="<?= e($courseLink) ?>">

        <button type="submit">Save Changes</button>

        <a href="index.php#courses">Cancel</a>

    </form>

</main>

</body>
</html>
