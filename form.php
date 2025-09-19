<?php
// Include the database connection file
include 'config.php';

// Define a variable to hold the error message
$error_message = '';

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form
    $name = strtoupper($_POST['name']); // Automatically converts the name to uppercase
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Server-side validation
    if (empty($name) || empty($email) || empty($phone)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } elseif (!is_numeric($phone) || strlen($phone) != 10) {
        $error_message = "Phone number must be 10 digits!";
    } else {
        // Use a prepared statement to prevent SQL Injection
        $stmt = $conn->prepare("INSERT INTO entries (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);

        // Execute the query
        if ($stmt->execute()) {
            // Redirect to view.php with a success message
            header("Location: view.php?status=success&message=Entry submitted successfully!");
            exit();
        } else {
            // Set error message if the query fails
            $error_message = "Error: " . $stmt->error;
        }
        
        // Close statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-lg p-4" style="width: 400px; border-radius: 10px">
        <h3 class="text-center mb-4">User Registration</h3>
        
        <?php
        // Display the error message if it is not empty
        if (!empty($error_message)) {
            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <form action="form.php" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" required oninput="this.value = this.value.toUpperCase();">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>