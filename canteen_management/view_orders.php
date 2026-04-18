<?php
include 'db.php';
if(isset($_GET['cancel'])){
    $id = $_GET['cancel'];
    mysqli_query($conn, "DELETE FROM orders WHERE order_id=$id");
    header("location:view_orders.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Orders</title><link rel="stylesheet" href="style.css"></head>
<body class="dashboard-body">
    <div class="container">
        <div class="header"><h1>Recent Orders</h1><a href="menu.php" class="back-btn">⬅ Back</a></div>
        <div class="table-card">
            <table class="styled-table">
                <thead><tr><th>ID</th><th>Item</th><th>Qty</th><th>Total</th><th>Action</th></tr></thead>
                <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM orders");
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td>#{$row['order_id']}</td>
                        <td>{$row['item_name']}</td>
                        <td>{$row['quantity']}</td>
                        <td style='color:green; font-weight:bold;'>₹{$row['total_price']}</td>
                        <td><a href='view_orders.php?cancel={$row['order_id']}' class='delete-btn' onclick='return confirm(\"Cancel order?\")'>Cancel</a></td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>