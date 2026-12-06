<?php

session_start();

require_once "config/database.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$error = "";


// Delete message
if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $sql = "DELETE FROM contact_messages WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $message = "Contact message deleted successfully.";

    } else {

        $error = "Unable to delete message.";

    }

    $stmt->close();
}


// Get all contact messages
$sql = "SELECT *
        FROM contact_messages
        ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Messages - Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>


<!-- Navigation -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a
            class="navbar-brand"
            href="admin_dashboard.php">

            Admin Dashboard

        </a>


        <a
            href="admin_logout.php"
            class="btn btn-light">

            Logout

        </a>

    </div>

</nav>


<div class="container mt-5">

    <h2 class="mb-4">
        Contact Messages
    </h2>


    <?php if ($message != "") { ?>

        <div class="alert alert-success">

            <?php
            echo htmlspecialchars($message);
            ?>

        </div>

    <?php } ?>


    <?php if ($error != "") { ?>

        <div class="alert alert-danger">

            <?php
            echo htmlspecialchars($error);
            ?>

        </div>

    <?php } ?>


    <div class="card shadow">

        <div class="card-body">

            <h4 class="mb-4">
                Messages Received From Students
            </h4>


            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Subject</th>

                            <th>Message</th>

                            <th>Received On</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($result && $result->num_rows > 0) { ?>

                            <?php while ($msg = $result->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php
                                        echo $msg["id"];
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $msg["name"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $msg["email"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $msg["subject"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo nl2br(
                                            htmlspecialchars(
                                                $msg["message"]
                                            )
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo date(
                                            "d-m-Y H:i",
                                            strtotime(
                                                $msg["created_at"]
                                            )
                                        );
                                        ?>
                                    </td>


                                    <td>

                                        <a
                                            href="admin_messages.php?delete=<?php echo $msg["id"]; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this message?');">

                                            Delete

                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center">

                                    No contact messages available.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <a
        href="admin_dashboard.php"
        class="btn btn-secondary mt-4 mb-5">

        Back to Admin Dashboard

    </a>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>