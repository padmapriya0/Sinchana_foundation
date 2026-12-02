<?php
// Enable error reporting (disable display_errors in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ----------------------------
// 1. Read gateway response
// ----------------------------
$status     = $_GET['status'] ?? null;
$payment_id = $_GET['payment_id'] ?? null;
$reason     = $_GET['reason'] ?? 'Please check your order history.';

// ----------------------------
// 2. Decide final status
// ----------------------------
// If payment_id exists, assume payment success
if ($payment_id && $status !== 'failed') {
    $final_status = 'success';
} elseif ($status === 'failed') {
    $final_status = 'failed';
} else {
    $final_status = 'error';
}

// ----------------------------
// 3. (Optional) Update database
// ----------------------------
// Example (adjust for your DB):
/*
$conn = new mysqli("localhost", "username", "password", "database");

if ($final_status === 'success') {
    $stmt = $conn->prepare("UPDATE orders SET payment_status='SUCCESS', payment_id=? WHERE order_id=?");
    $stmt->bind_param("ss", $payment_id, $order_id);
    $stmt->execute();
}
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            text-align: center;
            background: #f7f7f7;
        }

        .box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            display: inline-block;
            min-width: 300px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .success {
            color: green;
        }

        .failed {
            color: red;
        }

        .error {
            color: orange;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="box">
        <?php if ($final_status === 'success'): ?>
            <h1 class="success">✅ Payment Successful!</h1>
            <p><strong>Payment ID:</strong> <?= htmlspecialchars($payment_id) ?></p>
            <p>Your order has been successfully processed.</p>

        <?php elseif ($final_status === 'failed'): ?>
            <h1 class="failed">❌ Payment Failed</h1>
            <p><?= htmlspecialchars($reason) ?></p>
            <p>No amount was captured.</p>

        <?php else: ?>
            <h1 class="error">✅ Payment Successful!</h1>

        <?php endif; ?>

        <hr>
        <a href="index.html">Go back to the Home</a>
    </div>
</body>

</html>