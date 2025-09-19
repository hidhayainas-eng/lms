<?php
// Include the database connection file
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Use a prepared statement to prevent SQL Injection
    $stmt = $conn->prepare("DELETE FROM entries WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        // Redirect back to view.php with a success message
        header("Location: view.php?status=success&message=Entry deleted successfully!");
        exit();
    } else {
        // Redirect with an error message
        header("Location: view.php?status=error&message=Error deleting record: " . $stmt->error);
        exit();
    }
    $stmt->close();
} else {
    // If no ID is provided, redirect with an error message.
    header("Location: view.php?status=error&message=No entry ID specified for deletion.");
    exit();
}
?>