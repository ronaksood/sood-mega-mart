<?php
require_once 'backend/functions.php';

if (!isLoggedIn()) {
    header("Location: Login.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
?>
<html>
<head>
    <title>Thank You</title>
    <link rel="stylesheet" href="bill.css"> <!-- Reusing bill.css styles -->
    <link href="https://fonts.googleapis.com/css?family=Arvo" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        /* Additional styles specific to thank you page */
        .thank-you-message {
            margin: 20px 0;
            font-size: 18px;
            line-height: 1.6;
        }
        .order-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="sec">
        <h1><b>Order Confirmed!</b></h1>
        
        <div class="thank-you-message">
            <p>Thank you for your purchase, <?php echo $_SESSION['user_name']; ?>!</p>
            <p>Your order <strong>#<?php echo $order_id; ?></strong> has been confirmed.</p>
        </div>
        
        <div class="order-details">
            <p>A confirmation has been sent to: <strong><?php echo $_SESSION['user_email']; ?></strong></p>
            <p>We'll notify you when your order ships.</p>
        </div>
        
        <a href="index.php"><button class="btn1">Continue Shopping</button></a> 
    </div>
</body>
</html>