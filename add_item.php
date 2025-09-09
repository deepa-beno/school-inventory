<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $serial_no = $_POST['serial_no'];
    $purchase_date = $_POST['purchase_date'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $remark = $_POST['remark'];
    $category_id = $_POST['category_id'];

   // Validate category_id
    if ($category_id === 0) {
        header("Location: add_item.php?error=nocategory");
        exit();
    }

    // Prepare and execute insert
    $sql = "INSERT INTO item (item_name, serial_no, purchase_date, quantity, price, status, location, remark, category_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiddssi", $item_name, $serial_no, $purchase_date, $quantity, $price, $status, $location, $remark, $category_id);

    if ($stmt->execute()) {
        header("Location: add_item.php?success=1");
        exit();
    } else {
        header("Location: add_item.php?error=insert");
        exit();
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2>Inventory Management</h2>
        <ul>
            <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="category.php"><i class="fas fa-tags"></i> Category</a></li>
            <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
            <li><a href="view_item.php"><i class="fas fa-eye"></i> View Item</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h2>Add New Item</h2>
        </div>

        <!-- ✅ Success/Error Messages -->
        <?php
        if (isset($_GET['success'])) {
            echo "<p style='color:green; font-size:20px; font-weight:bold;'>✅ Item added successfully!</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'duplicate') {
            echo "<p style='color:red; font-size:20px; font-weight:bold;'>⚠️ Item with this Serial No already exists!</p>";
        } elseif (isset($_GET['error']) && $_GET['error'] == 'insert') {
            echo "<p style='color:red; font-size:20px; font-weight:bold;'>❌ Error inserting item. Please try again.</p>";
        }
        ?>
    <div class="item">
        <form method="POST" action="add_item.php" id="itemForm">
                    <input type="text" name="item_name" placeholder="Item Name" required><br>

                    <input type="text" name="serial_no" placeholder="Serial No" required><br>

                    <input type="date" name="purchase_date" placeholder="Purchase Date" required><br>

                    <input type="number" name="price" placeholder="Price" required><br>

                    <input type="number" name="quantity" placeholder="Quantity"required><br>

                    <select name="status" required>
                        <option value="Available">Available</option>
                        <option value="In Use">In Use</option>
                        <option value="Damage">Damage</option>
                    </select><br>

                    <input type="text" name="location" placeholder="Location" required>

                    <textarea name="remark" placeholder="Remark(optional)"></textarea><br>

                    <select name="category_id" required>
                        <option value="">Select Category</option>
                        <?php
                        include 'db.php';
                        $result = $conn->query("SELECT * FROM category");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['category_name']}</option>";
                        }
                        ?>
                    </select>

            <button type="submit" class="btn3">Add</button>
            <button type="button" onclick="clearInput()" class="btn_3">Clear</button>
        </form>

       
    </div>
</div>
 <script>
            function clearInput() {
                document.getElementById("itemForm").reset();
            }
        </script>
</body>
</html>