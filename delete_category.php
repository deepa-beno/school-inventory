<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Check if ID is passed
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize ID

    // Delete query
    $delete_sql = "DELETE FROM category WHERE category_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: category.php?deleted=1");
        exit();
    } else {
        header("Location: category.php?error=delete");
        exit();
    }
} else {
    header("Location: category.php");
    exit();
}
?>
