<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = trim($_POST['category_name']);

    // Check for empty input
    if (empty($category_name)) {
        header("Location: category.php?error=empty");
        exit();
    }

    // Check for duplicate category
    $check_sql = "SELECT * FROM category WHERE category_name = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $category_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: category.php?error=exists");
        exit();
    } else {
        // Insert new category
        $insert_sql = "INSERT INTO category (category_name) VALUES (?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("s", $category_name);

        if ($stmt->execute()) {
            header("Location: category.php?success=1");
            exit();
        } else {
            header("Location: category.php?error=insert");
            exit();
        }
    }
}

// ✅ Always fetch category list for display
$list_sql = "SELECT * FROM category ORDER BY category_id DESC";
$list_result = $conn->query($list_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <link rel="stylesheet" href="style.css">
    <!-- Optional: FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2>Inventory Management</h2>
        <ul>
            <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="category.php"><i class="fas fa-tags"></i> Category</a></li>
            <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
            <li><a href="view_item.php"><i class="fas fa-eye"></i> View Item</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h2>Add New Category</h2>
        </div>

        <?php
        if (isset($_GET['success'])) {
            echo "<p style='color:green; font-size:20px; font-weight:bold;'>✅ Category added successfully!</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'exists') {
            echo "<p style='color:red;font-size:20px; font-weight:bold;'>⚠️ Category already exists!</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'insert') {
            echo "<p style='color:red;font-size:20px; font-weight:bold;'>❌ Error inserting category.</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'empty') {
            echo "<p style='color:red;font-size:20px; font-weight:bold;'>⚠️ Category name cannot be empty.</p>";
        } elseif (isset($_GET['deleted'])) {
            echo "<p style='color:green;font-size:20px; font-weight:bold;'>🗑️ Category deleted successfully!</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'delete') {
            echo "<p style='color:red;font-size:20px; font-weight:bold;'>❌ Error deleting category.</p>";
        }
        ?>

        <form method="POST" action="category.php" id="categoryForm">
            <div class="item_text">
                <label>Category Name</label>
                <input type="text" name="category_name" required>
            </div>

            <button type="submit" class="btn3">Add Category</button>
            <button type="button" onclick="clearInput()" class="btn3">Clear</button>
        </form>

        <script>
            function clearInput() {
                document.getElementById("categoryForm").reset();
            }
        </script>

        <table border="1" cellpadding="8" cellspacing="0" style="margin-top:20px; width:100%; background:#f0f0f0;">
            <tr  style="background-color: #fcffa4;">

                <th>ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
            <?php if ($list_result && $list_result->num_rows > 0) { 
                while ($row = $list_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['category_id'] ?></td>
                        <td><?= $row['category_name'] ?></td>
                        <td>
                            <a href="delete_category.php?id=<?= $row['category_id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this category?');"
                               style="color:red; font-size:18px;">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
            <?php } } else { ?>
                <tr><td colspan="3">No categories found.</td></tr>
            <?php } ?>
        </table>

    </div>
</div>
</body>
</html>
