<?php

require_once "config/database.php";

if (!isset($_GET["id"])) {
    die("Course ID is missing.");
}

$id = intval($_GET["id"]);

$sql = "SELECT * FROM courses WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Course not found.");
}

$course = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($course["course_name"]); ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h1 class="mb-3">
            <?php echo htmlspecialchars($course["course_name"]); ?>
        </h1>

        <p>
            <strong>Description:</strong>
            <?php echo htmlspecialchars($course["description"]); ?>
        </p>

        <p>
            <strong>Duration:</strong>
            <?php echo htmlspecialchars($course["duration"]); ?>
        </p>

        <p>
            <strong>Price:</strong>
            ₹<?php echo htmlspecialchars($course["price"]); ?>
        </p>
<a
    href="enroll.php?course_id=<?php echo $course['id']; ?>"
    class="btn btn-primary">
    Enroll Now
</a>


        <a href="courses.php" class="btn btn-secondary">
            Back to Courses
        </a>

    </div>

</div>

</body>

</html>