<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$search = "";
if (isset($_POST['search'])) {
    $search = trim($_POST['keyword']);
    $stmt = $conn->prepare("SELECT item.*, category.category_name 
                            FROM item 
                            LEFT JOIN category ON item.category_id = category.category_id 
                            WHERE item.item_name LIKE ? OR item.serial_no LIKE ?");
    $likeSearch = "%$search%";
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
} else {
    $stmt = $conn->prepare("SELECT item.*, category.category_name 
                            FROM item 
                            LEFT JOIN category ON item.category_id = category.category_id");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Items</title>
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
            <h2>View Items</h2>
        </div>

        <form method="post">
           
            <input type="text" name="keyword" placeholder="Search..." value="<?= htmlspecialchars($search) ?>"><br>

            <button type="submit" name="search" class="btn3">Search</button>
            <button type="button" id='download' class="btn3">Download</button>
              <button type="button" class="btn3" onclick="window.location.href='view_item.php'">Clear</button>
        </form>

        <table  border="1" cellpadding="8" cellspacing="0" style="margin-top:20px; width:100%; background:#f0f0f0;" id="inventory">
           <thead>
        <tr  style="background-color: #fcffa4;">
                <th>Item ID</th><th>Name</th><th>Serial</th><th>Purchase Date</th>
                <th>Qty</th><th>Price</th><th>Status</th><th>Location</th>
                <th>Remark</th><th>Category</th><th>Action</th>
            </tr>
         </thead>

            <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['item_id']) ?></td>
                <td><?= htmlspecialchars($row['item_name']) ?></td>
                <td><?= htmlspecialchars($row['serial_no']) ?></td>
                <td><?= htmlspecialchars($row['purchase_date']) ?></td>
                <td><?= htmlspecialchars($row['quantity']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= htmlspecialchars($row['remark']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td>
                <a href="update_item.php?id=<?= $row['item_id'] ?>"><i class="fas fa-edit"></i></a> 
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const { jsPDF } = window.jspdf;

        document.getElementById("download").addEventListener("click", () => {
            const pdf = new jsPDF({ orientation: "landscape" });
            const table = document.getElementById("inventory");

            const headers = [];
            const rows = [];

            table.querySelectorAll("thead th").forEach(th =>
                headers.push(th.innerText)
            );
            

            table.querySelectorAll("tbody tr").forEach(tr => {
                const row = [];
                tr.querySelectorAll("td").forEach(td => row.push(td.innerText));
                rows.push(row);
            });

            pdf.autoTable({
                head: [headers],
                body: rows,
                styles: {
                    fontSize: 8,
                    cellPadding: 2,
                    overflow: 'linebreak'
                }
            });

            pdf.save("inventory-List.pdf");
        });
    });
      </script>
</body>
</html>