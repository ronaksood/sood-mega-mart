
<?php

require_once 'backend/functions.php';

if (!isLoggedIn()) {
    header("Location: Login.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;

// Get order details
$order = [];
$order_items = [];

if ($order_id) {
    try {
        // Get order
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $_SESSION['user_id']]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            // Get order items
            $stmt = $pdo->prepare("
                SELECT oi.*, p.name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?
            ");
            $stmt->execute([$order_id]);
            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        // Handle error
    }
}
?>
<html>
<head>
    <title> Billing</title>
    <link rel="stylesheet" href="bill.css">
    <link href="https://fonts.googleapis.com/css?family=Arvo" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="sec">
        <h1><b>Thanks for shopping!!</b></h1>
        
        <?php if ($order): ?>
            <div class="order-summary">
                <h3>Order #<?= $order['id'] ?></h3>
                <p>Date: <?= date('M j, Y', strtotime($order['created_at'])) ?></p>
                <p>Total: Rs <?= number_format($order['total_amount'], 2) ?></p>
                
                <h4>Items:</h4>
                <ul>
                    <?php foreach ($order_items as $item): ?>
                        <li><?= $item['name'] ?> - <?= $item['quantity'] ?> x Rs <?= number_format($item['price'], 2) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form class="log" action="backend/orders/process_payment.php" method="POST">
            <input type="hidden" name="order_id" value="<?= $order_id ?>">
            <input type="text" name="card_name" placeholder="Name on card" required>
            <input type="text" name="card_number" placeholder="Your Credit_card Number" required>
            <input type="date" name="expiry_date" placeholder="" required>
            <input type="text" name="cvc" placeholder="CVC" required>
            <input type="submit" class="btn1" value="Purchase">
        </form>
        <a href="index.php"><button class="btn2">Return to home page</button></a> 
    </div>
</body>
</html>