<?php

session_start();

require_once "config/database.php";

// Check if student is logged in
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

// Check if course ID is provided
if (!isset($_GET["course_id"])) {

    die("Course ID is missing.");

}

$user_id = $_SESSION["user_id"];
$course_id = intval($_GET["course_id"]);

// Check whether course exists
$sql = "SELECT * FROM courses WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    die("Course not found.");

}

$course = $result->fetch_assoc();

$stmt->close();


// Check whether student is already enrolled
$sql = "SELECT * FROM enrollments
        WHERE user_id = ? AND course_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $message = "You are already enrolled in this course.";

} else {

    // Insert enrollment
    $sql = "INSERT INTO enrollments (user_id, course_id)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $course_id);

    if ($stmt->execute()) {

        $message = "You have successfully enrolled in this course.";

    } else {

        $message = "Enrollment failed. Please try again.";

    }

}

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Course Enrollment</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-3">
            Course Enrollment
        </h2>

        <h4>
            <?php echo htmlspecialchars($course["course_name"]); ?>
        </h4>

        <div class="alert alert-success mt-3">

            <?php echo htmlspecialchars($message); ?>

        </div>

        <a
            href="dashboard.php"
            class="btn btn-primary">
            Go to Dashboard
        </a>

        <a
            href="courses.php"
            class="btn btn-secondary mt-2">
            Back to Courses
        </a>

    </div>

</div>

</body>

</html>