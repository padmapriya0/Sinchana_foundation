<?php
header('Content-Type: application/json');

// Include Composer autoloader
require 'vendor/autoload.php';

use Razorpay\Api\Api;

// --- CONFIGURATION (Replace with your keys) ---
// Keys look correct for testing.
$keyId = '';
$keySecret = '';

// Database details
define('DB_HOST', 'localhost');
define('DB_USER', 'Shinchana_Foundation');
define('DB_PASS', 'Shinchana_foundation123');
define('DB_NAME', 'Shinchana_foundation');


$api = new Api($keyId, $keySecret);

// --- 1. Get Data from POST Request ---
$name = $_POST['name'] ?? null;
$email = $_POST['email'] ?? null;
$mobile = $_POST['mobile'] ?? null;
$address = $_POST['address'] ?? null;
$city = $_POST['city'] ?? null;
$state = $_POST['state'] ?? null;
$pincode = $_POST['pincode'] ?? null;
$amount_rupees = $_POST['amount'] ?? null;

if (empty($name) || empty($email) || empty($amount_rupees)) {
    echo json_encode(['success' => false, 'error' => 'Missing form data.']);
    exit;
}

// === CRITICAL FIX: DEFINE $amount_paise HERE ===
$amount_paise = $amount_rupees * 100; // Convert Rupees to Paise

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // --- 2. STORE DATA IN DATABASE ---
    $sql = "INSERT INTO orders (customer_name, email, mobile, address, city, state, pincode, amount_rupees, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Payment Successful!')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $mobile, $address, $city, $state, $pincode, $amount_rupees]);
    $db_order_id = $pdo->lastInsertId();
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    exit;
}

// --- 3. Create Razorpay Order ---
$orderData = [
    'receipt'         => (string)$db_order_id, // Must be a string
    'amount'          => $amount_paise,        // <-- NOW THIS VARIABLE IS DEFINED
    'currency'        => 'INR',
    'payment_capture' => 1
];

try {
    $razorpayOrder = $api->order->create($orderData);
    $razorpay_order_id = $razorpayOrder['id'];

    // Update DB with the Razorpay Order ID for tracking
    $stmt = $pdo->prepare("UPDATE orders SET razorpay_order_id = ? WHERE id = ?");
    $stmt->execute([$razorpay_order_id, $db_order_id]);

    // --- 4. Send Order ID back to Client ---
    echo json_encode([
        'success' => true,
        'order_id' => $razorpay_order_id,
        'amount' => $amount_paise,
        'key_id' => $keyId,
    ]);
} catch (\Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Razorpay API Error: ' . $e->getMessage()]);
}
