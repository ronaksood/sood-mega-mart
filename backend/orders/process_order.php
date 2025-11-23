<?php
require_once __DIR__ . '/../functions.php';

if (!isLoggedIn()) {
    redirect("../../Login.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get cart items from session 
    $cart_items = $_SESSION['cart'] ?? [];
    
    if (empty($cart_items)) {
        redirect("../../index.php?error=Your cart is empty");
    }
    
    try {
        $pdo->beginTransaction();
        
        // Calculate total
        $total = 0;
        foreach ($cart_items as $item) {
            $product = getProductById($item['product_id']);
            $total += $product['price'] * $item['quantity'];
        }
        
        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();
        
        // Add order items
        foreach ($cart_items as $item) {
            $product = getProductById($item['product_id']);
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $product['price']]);
        }
        
        $pdo->commit();
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Redirect to billing page
        redirect("../../bill.php?order_id=$order_id");
    } catch (Exception $e) {
        $pdo->rollBack();
        redirect("../../index.php?error=Order processing failed: " . $e->getMessage());
    }
} else {
    redirect("../../index.php");
}
?>