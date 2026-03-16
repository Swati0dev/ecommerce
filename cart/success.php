<?php
require '../include/load.php';
checkLogin();

$tid = $_GET['tid'] ?? null;

if (!$tid) {
    die('Payment failed.');
}

// 1. Verify payment with Stripe (Server-side)
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

$intent = \Stripe\PaymentIntent::retrieve($tid);

if ($intent->status === 'succeeded') {

    // 2. Calculate total again (Security)
    $total = 0;
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $price = $stmt->fetchColumn();
        $total += $price * $qty;
    }

    // 3. Insert Order
    $stmt = $pdo->prepare(
        "INSERT INTO orders (users_id, total_amount, status, created_at)
         VALUES (?, ?, 'Pending', NOW())"
    );
    $stmt->execute([$_SESSION['users_id'], $total]);
    $order_id = $pdo->lastInsertId();

    // 4. Insert Order Items
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$order_id, $pid, $qty, $price]);
    }

    // 5. Clear cart
    unset($_SESSION['cart']);

    echo "<h1>Payment Successful! 🎉</h1>";
    echo "<p>Your order has been placed.</p>";
    echo "<a href='../index.php'>Go Home</a>";

    // 6. Send confirmation email
        $msg = "
                <h1>Order Confirmation</h1>
                <p>Thank you for your order.</p>
                <p><strong>Transaction ID:</strong> $tid</p>
                <p><strong>Total Amount:</strong> $$total</p>
                <p>Your order will be processed soon.</p>
                ";

                sendEmail($_SESSION['users_email'], 'Your Order Receipt', $msg);


} else {
    echo "Payment not completed.";
}
