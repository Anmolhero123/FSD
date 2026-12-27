<?php

// Turns a number into "1 week" or "6 weeks"
function formatDuration($weeks) {
    return $weeks == 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only courses at one level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => strtolower($course['Level']) === strtolower($level)
    );
}

// Builds course summary lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) =>
            $course['CourseName'] . " - " .
            formatDuration($course['DurationWeeks']),
        $courses
    );
}

// Adds up all course lengths
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) =>
            $total + (int)$course['DurationWeeks'],
        0
    );
}

// Safely displays text
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Gets the correct image path
function courseImagePath($image) {
    if (empty($image)) {
        return '';
    }

    // Existing external image URLs
    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }

    // Uploaded image filenames
    return 'uploads/' . rawurlencode(basename($image));
}

// Deletes an uploaded image
function deleteCourseImage($filename) {
    if (empty($filename)) {
        return;
    }

    // Do not delete external images
    if (filter_var($filename, FILTER_VALIDATE_URL)) {
        return;
    }

    $filename = basename($filename);
    $path = __DIR__ . '/uploads/' . $filename;

    if (is_file($path)) {
        unlink($path);
    }
}

// Validates and saves an uploaded image
function uploadCourseImage($file, &$errors) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'There was a problem uploading the image.';
        return null;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Image must be 2 MB or smaller.';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid uploaded file.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mime])) {
        $errors[] = 'Only JPG, PNG and WebP images are allowed.';
        return null;
    }

    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory)) {
        if (!mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            $errors[] = 'Could not create the uploads folder.';
            return null;
        }
    }

    

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . $filename)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $filename;
}
?>
