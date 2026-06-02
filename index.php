<?php
// 1. CONFIGURATION
$gateway_url = "https://khqr.cc/api/payment/request";
$profile_id  = "EsxfNlx0W3FkEH2Ome8jnNloNMbobTAi";
$secret_key  = "UehczjC51IDG6RMVqh796PYRsGLcBuYx"; // សូមប្ដូរដាក់ Secret Key ពិតប្រាកដរបស់អ្នក

// ទទួលទិន្នន័យពី Telegram Bot តាមរយៈ URL Parameters
$user_id      = isset($_GET['user_id']) ? $_GET['user_id'] : '0';
$product_name = isset($_GET['product']) ? $_GET['product'] : 'Web Order';
$amount       = isset($_GET['price']) ? floatval($_GET['price']) : 0.00;

// ប្រសិនបើគ្មានទិន្នន័យគ្រប់គ្រាន់ មិនអនុញ្ញាតឱ្យបន្តឡើយ
if ($user_id == '0' || $amount <= 0) {
    die("ទិន្នន័យមិនត្រឹមត្រូវ! Invalid payment request.");
}

// 2. TRANSACTION DETAILS (ទិន្នន័យប្រែប្រួលតាមការទិញជាក់ស្តែង)
$payment_data = [
    // បញ្ចូល user_id ទៅក្នុង transaction_id ដើម្បីងាយស្រួលស្គាល់ពេលមាន Callback ត្រឡប់មកវិញ
    "transaction_id" => "RITH_" . $user_id . "_" . time(), 
    "amount"         => $amount,
    "success_url"    => "https://t.me/Rith_Store_CreativeCloud_bot", // ទំព័របន្ទាប់ពីបង់លុយរួច
    "remark"         => substr($product_name, 0, 15) // កំណត់ត្រាសម្គាល់ផលិតផល
];

// 3. SECURITY (HASHING)
$raw_string = $secret_key 
            . $payment_data['transaction_id'] 
            . $payment_data['amount'] 
            . $payment_data['success_url'] 
            . $payment_data['remark'];

$payment_data['hash'] = sha1($raw_string);

// 4. REDIRECT TO KHQR GATEWAY
$final_url = $gateway_url . "/" . $profile_id . "?" . http_build_query($payment_data);

header("Location: " . $final_url);
exit;
?>