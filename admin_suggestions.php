
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

require_once "config/database.php";

$message = "";

// Delete a suggestion
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["delete_id"])) {

    $delete_id = (int) $_POST["delete_id"];

    if ($delete_id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM suggestions WHERE id = ?"
        );
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $message = "Suggestion deleted successfully.";
        } else {
            $message = "Unable to delete the suggestion.";
        }

        $stmt->close();
    }
}

// Get all suggestions with student details
$sql = "SELECT suggestions.*, users.name, users.email
        FROM suggestions
        LEFT JOIN users ON suggestions.user_id = users.id
        ORDER BY suggestions.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Suggestions - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">
            Educational Website - Admin
        </a>
        <a class="btn btn-outline-light" href="admin_dashboard.php">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Student Suggestions & Feedback</h2>

    <?php if ($message !== "") { ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if ($result && $result->num_rows > 0) { ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Suggestion</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo (int) $row["id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["name"] ?? "Unknown"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["email"] ?? ""); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["subject"]); ?>
                        </td>

                        <td>
                            <?php echo nl2br(htmlspecialchars($row["message"])); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["created_at"]); ?>
                        </td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this suggestion?');">

                                <input type="hidden"
                                       name="delete_id"
                                       value="<?php echo (int) $row["id"]; ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    <?php } else { ?>

        <div class="alert alert-info">
            No student suggestions have been submitted yet.
        </div>

    <?php } ?>
</div>

</body>
</html>
