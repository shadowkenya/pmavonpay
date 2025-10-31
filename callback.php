<?php
// callback.php
// This endpoint receives JSON POSTs from Safaricom with transaction result
// Make sure it's publicly accessible and uses https for production

$input = file_get_contents('php://input');
file_put_contents('mpesa_callback.log', date('c') . " - " . $input . PHP_EOL, FILE_APPEND);

// parse json
$data = json_decode($input, true);

// Example: store into DB or mark order paid
// $data['Body']['stkCallback'] contains result
/* structure example:
{
  "Body": {
    "stkCallback": {
      "MerchantRequestID":"...",
      "CheckoutRequestID":"...",
      "ResultCode":0,
      "ResultDesc":"The service request is processed successfully.",
      "CallbackMetadata": {
         "Item": [...]
      }
    }
  }
}
*/

if (isset($data['Body']['stkCallback'])) {
    $cb = $data['Body']['stkCallback'];
    $checkoutId = $cb['CheckoutRequestID'] ?? '';
    $resultCode = $cb['ResultCode'] ?? null;
    $resultDesc = $cb['ResultDesc'] ?? '';

    // If success (ResultCode == 0), extract MpesaReceiptNumber and Amount
    if ($resultCode == 0 && isset($cb['CallbackMetadata']['Item'])) {
        $items = $cb['CallbackMetadata']['Item'];
        $mpesaReceipt = '';
        $amount = 0;
        foreach ($items as $item) {
            if (strtolower($item['Name']) === 'mpesa receipt number') $mpesaReceipt = $item['Value'];
            if (strtolower($item['Name']) === 'amount') $amount = $item['Value'];
            // other items: TransactionDate, PhoneNumber, etc.
        }
        // TODO: update order in DB using $checkoutId and mark as paid
    } else {
        // Failed or cancelled
    }
}

// Always return 200
http_response_code(200);
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Received']);
