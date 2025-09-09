<?php
include 'db.php';
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No item ID provided.");
}

$id = intval($_GET['id']); // Sanitize input

// Fetch current item details
$item_query = $conn->prepare("SELECT * FROM item WHERE item_id = ?");
$item_query->bind_param("i", $id);
$item_query->execute();
$item_result = $item_query->get_result();

if ($item_result->num_rows === 0) {
    die("Error: Item not found.");
}
$item = $item_result->fetch_assoc();

// Fetch categories
$category = $conn->query("SELECT * FROM category");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $serial_no = $_POST['serial_no'];
    $purchase_date = $_POST['purchase_date'];
    $price = $_POST['price'];
     $quantity = $_POST['quantity'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $remark = $_POST['remark'];
    $category_id = $_POST['category_id'];


   $stmt = $conn->prepare("UPDATE item SET item_name = ?, serial_no =?, purchase_date = ?, price = ?, quantity = ?, status = ?, location = ?, remark = ?, category_id=?  WHERE item_id = ?");
    $stmt->bind_param("sssdissssi",$item_name, $serial_no, $purchase_date, $price, $quantity, $status, $location, $remark, $category_id, $id);
    $stmt->execute();

   if ($stmt->execute()) {
        header("Location: view_item.php");
        exit;
    } else {
        echo "Error updating item: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="item">
    <h2>Edit Inventory Item</h2>
    <form method="POST">
        Item Name:<br>
        <input type="text" name="item_name" value="<?= $item['item_name'] ?>" required><br>
         
        Serial No:<br>
        <input type="text" name="serial_no" value="<?= $item['serial_no'] ?>" required><br>

        Purchase Date:<br>
        <input type="date" name="purchase_date" value="<?= $item['purchase_date'] ?>" required><br>

        Price:<br>
        <input type="text" name="price" value="<?= $item['price'] ?>" required><br>
        
         Quantity:<br>
        <input type="text" name="quantity" value="<?= $item['quantity'] ?>" required><br>
        
         Status:<br>
         <select name="status" required>
                        <option value="Available">Available</option>
                        <option value="In Use">In Use</option>
                        <option value="Damage">Damage</option>
                    </select><br>

        Location:<br>
        <input type="text" name="location" value="<?= htmlspecialchars($item['location']) ?>"><br>
        Remark:<br>
        <textarea name="remark"><?= htmlspecialchars($item['remark']) ?></textarea><br>

         Category:<br>
        <input type="text" name="category_id" value="<?= $item['category_id'] ?>" required><br>
        

        <button type="submit" class="btn3">Update</button>
    </form>
</div>
</body>
</html>