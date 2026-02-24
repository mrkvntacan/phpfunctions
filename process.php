<?php

function calculateSubtotal($price, $quantity) {
    return $price * $quantity;
}

function calculateDiscount($subtotal, $discountRate = 10) {
    return ($subtotal * $discountRate) / 100;
}


function calculateTax($amount, $taxRate = 12) {
    return ($amount * $taxRate) / 100;
}


function calculateFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}


function formatCurrency($amount) {
    return '₱ ' . number_format($amount, 2);
}


function generateTransactionId() {
    return 'TXN-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $itemName = $_POST['item_name'];
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    
    $itemNameUpper = strtoupper($itemName);
    
    $nameLength = strlen($itemName);
    
    $subtotal = calculateSubtotal($price, $quantity);
    $discount = calculateDiscount($subtotal, 10); 
    $amountAfterDiscount = $subtotal - $discount;
    $tax = calculateTax($amountAfterDiscount, 12); 
    $finalAmount = calculateFinalAmount($subtotal, $discount, $tax);
    
    $finalAmountRounded = round($finalAmount, 2);
    
    $transactionId = generateTransactionId();
    
    $transactionDate = date('F d, Y ');
    
} else {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h1>Transaction Receipt</h1>
            <p class="transaction-id"><?php echo $transactionId; ?></p>
            <p class="transaction-date"><?php echo $transactionDate; ?></p>
        </div>

        <div class="receipt-body">
            
            <div class="info-row">
                <span class="info-label">Item Name:</span>
                <span class="info-value item-name-display">
                    <?php echo $itemNameUpper; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Unit Price:</span>
                <span class="info-value"><?php echo formatCurrency($price); ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Quantity:</span>
                <span class="info-value"><?php echo $quantity; ?> item(s)</span>
            </div>

            <div class="divider"></div>
            
            <div class="calculation-section">
                <div class="calc-row">
                    <span class="calc-label">Subtotal:</span>
                    <span class="calc-value"><?php echo formatCurrency($subtotal); ?></span>
                </div>

                <div class="calc-row">
                    <span class="calc-label">Discount (10%):</span>
                    <span class="calc-value discount-value">- <?php echo formatCurrency($discount); ?></span>
                </div>

                <div class="calc-row">
                    <span class="calc-label">Amount After Discount:</span>
                    <span class="calc-value"><?php echo formatCurrency($amountAfterDiscount); ?></span>
                </div>

                <div class="calc-row">
                    <span class="calc-label">Tax (12% VAT):</span>
                    <span class="calc-value tax-value">+ <?php echo formatCurrency($tax); ?></span>
                </div>

                <div class="total-row">
                    <span class="total-label">TOTAL AMOUNT:</span>
                    <span class="total-value"><?php echo formatCurrency($finalAmountRounded); ?></span>
                </div>
            </div>

            <a href="index.php" class="btn-back"> New Transaction</a>
        </div>
    </div>
</body>
</html>