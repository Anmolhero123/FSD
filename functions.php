<?php

// Turns a number into "1 week" or "6 weeks"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (filter = keep some)
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds "Title (Length)" lines (map = change each one)
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// Adds up all the course lengths (reduce = one value)
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

  $featuredCourses = [
    [
      "title" => "Computer Science",
      "description" => "Understand computers, programming and the technology around us.",
      "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80",
      "alt" => "Computer circuit board and electronic components",
      "link" => "https://www.geeksforgeeks.org/",
      "category" => [
        "Name" => "TECHNOLOGY",
        "Color" => "blue",
        "Level" => "Beginner",
        "Length" => 6
      ]
    ],
    [
      "title" => "Science & Research",
      "description" => "Explore scientific concepts and discover how the world works.",
      "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80",
      "alt" => "Digital globe representing science and technology",
      "link" => "https://www.khanacademy.org/",
      "category" => [
        "Name" => "SCIENCE",
        "Color" => "purple",
        "Level" => "Intermediate",
        "Length" => 8
      ]
    ],
    [
      "title" => "Business Studies",
      "description" => "Learn about management, economics and entrepreneurship.",
      "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80",
      "alt" => "Notebook and documents arranged on a study desk",
      "link" => "https://www.coursera.org/",
      "category" => [
        "Name" => "BUSINESS",
        "Color" => "orange",
        "Level" => "Beginner",
        "Length" => 5
      ]
    ]
  ];