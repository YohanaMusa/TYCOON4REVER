<?php
require_once __DIR__.'/../includes/db.php';

$data = file_get_contents('php://input');
file_put_contents(__DIR__."/../logs/mpesa_callback.log", date('Y-m-d H:i:s')." - ".$data.PHP_EOL, FILE_APPEND);

if(!$data){ http_response_code(400); die("No data"); }

$json = json_decode($data, true);

if(isset($json['Body']['stkCallback'])){
    $stkCallback = $json['Body']['stkCallback'];
    $resultCode = $stkCallback['ResultCode'];
    $resultDesc = $stkCallback['ResultDesc'];
    $checkoutId = $stkCallback['CheckoutRequestID'];

    $mpesaReceipt = '';
    $amount = 0;
    $phone = '';
    $accountRef = '';

    if(isset($stkCallback['CallbackMetadata'])){
        foreach($stkCallback['CallbackMetadata']['Item'] as $item){
            if($item['Name'] == "Amount") $amount = $item['Value'];
            if($item['Name'] == "MpesaReceiptNumber") $mpesaReceipt = $item['Value'];
            if($item['Name'] == "PhoneNumber") $phone = $item['Value'];
        }
    }

    // Pata order_id kutoka AccountReference (mfano "ORDER-15")
    if(isset($stkCallback['MerchantRequestID'])){
        $accountRef = $stkCallback['MerchantRequestID'];
    }
    if(isset($stkCallback['CheckoutRequestID'])){
        $accountRef = $stkCallback['CheckoutRequestID'];
    }

    // Lakini kwa uhalisia, Safaricom hutuma AccountReference tuliyopeleka
    if(isset($json['Body']['stkCallback']['AccountReference'])){
        $accountRef = $json['Body']['stkCallback']['AccountReference'];
    }

    // Pata order_id
    if(strpos($accountRef, "ORDER-") === 0){
        $order_id = (int) str_replace("ORDER-", "", $accountRef);

        if($resultCode == 0){
            $st = $pdo->prepare("UPDATE orders SET payment_status=?, mpesa_receipt=?, order_status=? WHERE id=?");
            $st->execute(['Paid', $mpesaReceipt, 'Processing', $order_id]);
        } else {
            $st = $pdo->prepare("UPDATE orders SET payment_status=? WHERE id=?");
            $st->execute(['Failed: '.$resultDesc, $order_id]);
        }
    }
}

// Response kwa Safaricom
header('Content-Type: application/json');
echo json_encode(["ResultCode"=>0,"ResultDesc"=>"Callback processed"]);
