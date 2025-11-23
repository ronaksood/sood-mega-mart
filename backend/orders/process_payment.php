
<?php
require_once __DIR__ . '/../functions.php';

if (!isLoggedIn()) {
    redirect("../../Login.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? 0;
    $card_name = sanitizeInput($_POST['card_name']);
    $card_number = sanitizeInput($_POST['card_number']);
    $expiry_date = sanitizeInput($_POST['expiry_date']);
    $cvc = sanitizeInput($_POST['cvc']);

    
    
   
        try {
            
            
            $stmt = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ? AND user_id = ?");
            $stmt->execute([$order_id, $_SESSION['user_id']]);
            
            // Redirect to thank you page or order confirmation
            redirect("../../thank_you.php?order_id=$order_id"); 
        } catch (PDOException $e) {
            $errors[] = "Payment processing failed";
        }
    }
    
    // If there are errors, redirect back with error messages
    if (!empty($errors)) {
        $errorString = implode("|", $errors);
        redirect("../../bill.php?order_id=$order_id&error=" . urlencode($errorString));
    }
 else {
    redirect("../../index.php");
}
?>