<?php
include 'db.php';

if(isset($_POST['submit'])){
    // Using mysqli_real_escape_string to prevent errors with special characters like (')
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $ing = mysqli_real_escape_string($conn, $_POST['ingredients']);

    // Check if the query runs successfully
    $query = "INSERT INTO items (item_name, price, ingredients) VALUES ('$name', '$price', '$ing')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Item Added Successfully!'); window.location.href='view_items.php';</script>";
    } else {
        // This will print the exact error if the query fails
        die("Database Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Food Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <div class="container small-container">
        <div class="header">
            <h1>Add New Item</h1>
            <a href="menu.php" class="back-btn">⬅ Back</a>
        </div>

        <div class="form-card">
            <form method="POST">
                <div class="input-group">
                    <label>Item Name</label>
                    <input type="text" name="name" placeholder="e.g. Cheese Burger" required>
                </div>

                <div class="input-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" placeholder="0" required>
                </div>

                <div class="input-group">
                    <label>Ingredients</label>
                    <textarea name="ingredients" rows="3" placeholder="List ingredients here..." required></textarea>
                </div>

                <button type="submit" name="submit" class="submit-btn">Save Item</button>
            </form>
        </div>
    </div>
</body>
</html>