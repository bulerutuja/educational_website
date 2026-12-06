
<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION["user_id"];
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($subject === "" || $message === "") {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO suggestions (user_id, subject, message)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("iss", $user_id, $subject, $message);

        if ($stmt->execute()) {
            $success = "Your suggestion has been submitted successfully!";
        } else {
            $error = "Unable to submit your suggestion. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suggestions - Educational Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Educational Website</a>
        <a class="btn btn-light" href="dashboard.php">Dashboard</a>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 650px;">
        <div class="card-body p-4">
            <h2 class="mb-3">Suggestions & Feedback</h2>

            <p class="text-muted">
                Help us improve the website by sharing your ideas or reporting a problem.
            </p>

            <?php if ($success !== "") { ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php } ?>

            <?php if ($error !== "") { ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" id="subject" name="subject"
                           class="form-control" maxlength="150" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Your Suggestion</label>
                    <textarea id="message" name="message"
                              class="form-control" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit Suggestion
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
