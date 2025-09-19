<?php
// Include the database connection file
include 'config.php';

// Define a variable to hold the error message
$error_message = '';

// Check if an ID is provided via GET and fetch existing data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Prepared statement for fetching data
    $stmt = $conn->prepare("SELECT * FROM entries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

} else {
    // Redirect if no ID is provided
    header("Location: view.php?status=error&message=No entry ID specified for update.");
    exit();
}

// Handle form submission for updating the record
if (isset($_POST['update'])) {
    // Get data from the form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $id_to_update = $_POST['id'];

    // Server-side validation
    if (empty($name) || empty($email) || empty($phone)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } elseif (!is_numeric($phone) || strlen($phone) != 10) {
        $error_message = "Phone number must be 10 digits!";
    } else {
        // Automatically convert name to uppercase before updating
        $name = strtoupper($name);

        // Prepared statement for updating data
        $stmt = $conn->prepare("UPDATE entries SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $phone, $id_to_update);
        
        if ($stmt->execute()) {
            header("Location: view.php?status=success&message=Entry updated successfully!");
            exit();
        } else {
            $error_message = "Error updating record: " . $stmt->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Entry - Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Update Entry</h2>
        
        <?php
        // Display the error message if it is not empty
        if (!empty($error_message)) {
            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" class="form-control" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>
            <button type="submit" name="update" class="btn btn-success">Update</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>