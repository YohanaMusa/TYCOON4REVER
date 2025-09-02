<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/helpers.php';
require_login();

// Order iliyowekwa tayari (mfano baada ya checkout)
$order_id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$st->execute([$order_id, current_user()['id']]);
$order = $st->fetch();

if(!$order){
    die("Order not found");
}

// M-Pesa Credentials
$consumerKey = "YOUR_CONSUMER_KEY";
$consumerSecret = "YOUR_CONSUMER_SECRET";
$BusinessShortCode = "174379"; // Test Paybill
$Passkey = "YOUR_PASSKEY";

// Generate Access Token
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic " . base64_encode($consumerKey . ":" . $consumerSecret)]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);

$access_token = json_decode($response)->access_token;

// STK Push Request
$url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$callback_url = "https://yourdomain.com/public/callback.php";

$timestamp = date("YmdHis");
$password = base64_encode($BusinessShortCode . $Passkey . $timestamp);

$payload = [
    "BusinessShortCode" => $BusinessShortCode,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => $order['total'], // bei ya order
    "PartyA" => "2547XXXXXXXX", // namba ya customer
    "PartyB" => $BusinessShortCode,
    "PhoneNumber" => "2547XXXXXXXX", // namba ya customer
    "CallBackURL" => $callback_url,
    "AccountReference" => "ORDER-" . $order_id, // Hii ndiyo tutatumia kurudisha order
    "TransactionDesc" => "TYCOON4REVER Order Payment"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer ".$access_token
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$result = curl_exec($ch);
curl_close($ch);

// Hifadhi log
file_put_contents(__DIR__."/../logs/stkpush.log", date('Y-m-d H:i:s')." - ".$result.PHP_EOL, FILE_APPEND);

// Mpe user feedback
echo "<h2>Payment Request Sent</h2>";
echo "<p>Please check your phone to complete the payment.</p>";
?>
