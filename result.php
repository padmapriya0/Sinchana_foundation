<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('QVRIQi3OsrTstfouduz2bAiq');

$host = "localhost";
$user = "sinchanafoundation";
$pass = "sinchanafoundation@2024";
$dbname = "sinchana";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_GET['session_id'])) die("No session ID found");

$session_id = $_GET['session_id'];

try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);

    if ($session->payment_status === 'paid') {
        $stmt = $conn->prepare("UPDATE payments SET payment_status = 'paid' WHERE stripe_session_id = ?");
        $stmt->bind_param("s", $session_id);
        $stmt->execute();
        $stmt->close();
    }

    echo "<h1>✅ Payment Successful!</h1>";
    echo "<p>Thank you for your payment.</p>";
} catch (Exception $e) {
    echo "<h1>Error:</h1><p>" . $e->getMessage() . "</p>";
}

$conn->close();
