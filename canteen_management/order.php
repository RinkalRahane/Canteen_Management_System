<?php
include 'db.php';
if(isset($_POST['order'])){
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;
    mysqli_query($conn, "INSERT INTO orders (item_name, quantity, total_price) VALUES ('$item', '$qty', '$total')");
    echo "<script>alert('Order Placed! Total: ₹$total');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <div class="small-container">
        <div class="header">
            <h1>New Order</h1>
            <a href="menu.php" class="back-btn">⬅ Back</a>
        </div>
        <div class="form-card">
            <form method="POST">
                <input type="text" name="item" placeholder="Food Name" required>
                <input type="number" name="price" placeholder="Price per unit" required>
                <input type="number" name="qty" placeholder="Quantity" required>
                <button name="order" class="submit-btn">Place Order</button>
            </form>
        </div>
    </div>
</body>
</html>