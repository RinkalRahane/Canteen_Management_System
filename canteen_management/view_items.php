<?php
include 'db.php';
if(isset($_GET['del'])){
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM items WHERE item_id=$id");
    header("location:view_items.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Menu List</title><link rel="stylesheet" href="style.css"></head>
<body class="dashboard-body">
    <div class="container">
        <div class="header"><h1>Food Menu</h1><a href="menu.php" class="back-btn">⬅ Back</a></div>
        <div class="table-card">
            <table class="styled-table">
                <thead><tr><th>ID</th><th>Item</th><th>Price</th><th>Ingredients</th><th>Action</th></tr></thead>
                <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM items");
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td>{$row['item_id']}</td>
                        <td><b>{$row['item_name']}</b></td>
                        <td>₹{$row['price']}</td>
                        <td>{$row['ingredients']}</td>
                        <td><a href='view_items.php?del={$row['item_id']}' class='delete-btn' onclick='return confirm(\"Delete this item?\")'>Delete</a></td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>