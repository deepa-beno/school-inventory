<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Total Categories
$category_query = "SELECT COUNT(*) AS total_category FROM category";
$category_result = $conn->query($category_query);
$category = $category_result->fetch_assoc()['total_category'];

// Total Items
$item_query = "SELECT COUNT(*) AS total_item FROM item";
$item_result = $conn->query($item_query);
$item = $item_result->fetch_assoc()['total_item'];

// Total Stock (sum of all quantities)
$stock_query = "SELECT SUM(quantity) AS total_stock FROM item";
$stock_result = $conn->query($stock_query);
$stock = $stock_result->fetch_assoc()['total_stock'];

// Total Users
$user_query = "SELECT COUNT(*) AS total_user FROM user";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc()['total_user'];


$data = [
    "Categories" => $category,
    "Items" => $item,
    "Stock" => $stock,
    "Users" => $user
];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Inventory Management</h2>
            <ul>
                <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="dashboard.php"><i class="fas fa-dashboard"></i>Dashboard</a></li>
                 <li><a href="category.php"><i class="fas fa-tags"></i> Category</a></li>
                <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
                <li><a href="view_item.php"><i class="fas fa-eye"></i> View Item</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>

            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
             <!-- Header Bar -->
           <div class="header-bar">
      <h1>Dashboard </h1>
      <a href="logout.php" style="color:black; background:yellow; border-radius: 20px; font-size:16px; font-weight: 700; padding: 10px;">Logout</a>
    </div>

    <div class="cards">
      <div class="card">
        <h3>Total Category</h3>
        <p><?php echo $category; ?></p>
      </div>
      <div class="card">
        <h3>Total Item</h3>
        <p><?php echo $item; ?></p>
      </div>
      <div class="card">
        <h3>Total Stock</h3>
        <p><?php echo $stock; ?></p>
      </div>
      <div class="card">
        <h3>Total User</h3>
        <p><?php echo $user; ?></p>
      </div>
           <div class="chart">
            <canvas id="updateChart"></canvas>
              
    </div>

    </div>
    
   <script>
const ctx = document.getElementById('updateChart').getContext('2d');

const updateChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_keys($data)); ?>,
        datasets: [{
            label: 'Inventory Overview',
            data: <?php echo json_encode(array_values($data)); ?>,
            backgroundColor: [
                'rgba(0, 123, 255, 0.7)',
                'rgba(40, 167, 69, 0.7)',
                'rgba(255, 193, 7, 0.7)',
                'rgba(220, 53, 69, 0.7)'
            ],
            borderColor: [
                'rgba(0, 123, 255, 1)',
                'rgba(40, 167, 69, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(220, 53, 69, 1)'
            ],
            borderWidth: 2,
            borderRadius: 8,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'right',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'rectRounded',
                    color: '#333',
                    font: {
                        size: 14,
                        weight: 'bold'
                    },
                    generateLabels: function(chart) {
                        const data = chart.data;
                        if (data.datasets.length) {
                            return data.labels.map((label, i) => {
                                const backgroundColor = data.datasets[0].backgroundColor[i];
                                return {
                                    text: label,
                                    fillStyle: backgroundColor,
                                    strokeStyle: backgroundColor,
                                    lineWidth: 1,
                                    hidden: false,
                                    index: i
                                };
                            });
                        }
                        return [];
                    }
                }
            },
            tooltip: {
                backgroundColor: '#333',
                titleColor: '#fff',
                bodyColor: '#fff',
                cornerRadius: 6,
                padding: 10
            }
        },
        scales: {
            x: {
                ticks: {
                    color: '#555',
                    font: {
                        size: 14,
                        weight: '600'
                    }
                },
                grid: {
                    display: false
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    color: '#555',
                    font: {
                        size: 14,
                        weight: '600'
                    }
                },
                grid: {
                    color: 'rgba(200, 200, 200, 0.2)'
                }
            }
        }
    }
});

</script>

</body>
</html>
