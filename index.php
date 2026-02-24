<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction System - Input Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Transaction System</h1>
        <p class="subtitle">Enter your transaction details below</p>
        
        <form action="process.php" method="POST">
            <div class="form-group">
                <label for="item_name">Item Name</label>
                <input 
                    type="text" 
                    id="item_name" 
                    name="item_name" 
                    placeholder="e.g., Laptop, Phone, Book" 
                    required
                >
                <p class="helper-text">Enter the name of the item you're purchasing</p>
            </div>

            <div class="form-group">
                <label for="price">Price (PHP)</label>
                <input 
                    type="number" 
                    id="price" 
                    name="price" 
                    placeholder="0.00" 
                    step="0.01" 
                    min="0.01"
                    required
                >
                <p class="helper-text">Enter the unit price of the item</p>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input 
                    type="number" 
                    id="quantity" 
                    name="quantity" 
                    placeholder="1" 
                    min="1"
                    required
                >
                <p class="helper-text">Enter the number of items</p>
            </div>

            <button type="submit" class="btn-submit">
                Process Transaction 
            </button>
        </form>
    </div>
</body>
</html>