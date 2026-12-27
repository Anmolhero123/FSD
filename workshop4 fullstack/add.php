<?php
require_once 'connect.php';
require_once 'functions.php';

$errors = [];

$departmentID = '';
$courseName = '';
$description = '';
$level = 'Beginner';
$durationWeeks = '';
$imageAlt = '';
$courseLink = '';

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

    // Upload image
    $imageFile = null;

    if (isset($_FILES['file'])) {
        $imageFile = uploadCourseImage($_FILES['file'], $errors);
    }

    // Insert into database
    if (empty($errors)) {

        try {

            $sql = "
                INSERT INTO Course
                (
                    DepartmentID,
                    CourseName,
                    Description,
                    Level,
                    DurationWeeks,
                    ImageURL,
                    ImageAlt,
                    CourseLink
                )
                VALUES
                (
                    :departmentID,
                    :courseName,
                    :description,
                    :level,
                    :durationWeeks,
                    :imageURL,
                    :imageAlt,
                    :courseLink
                )
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'departmentID' => $validDepartmentID,
                'courseName' => $courseName,
                'description' => $description,
                'level' => $level,
                'durationWeeks' => $validDuration,
                'imageURL' => $imageFile,
                'imageAlt' => $imageAlt,
                'courseLink' => $courseLink
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imageFile !== null) {
                deleteCourseImage($imageFile);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Check your database fields.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | NEXUS</title>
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
            <h2>Add a new course</h2>
            <p>Enter the course details below.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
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

        <label for="file">Course Image (JPG, PNG or WebP, maximum 2 MB)</label>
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

        <button type="submit">Add Course</button>

        <a href="index.php#courses">Cancel</a>

    </form>

</main>

</body>
</html>
