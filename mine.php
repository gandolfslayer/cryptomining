<?php
session_start();
include 'setting.php';
$mydate = date('Y-m-d H:i');
$ip_address = $_SERVER['REMOTE_ADDR'];


if (isset($_SESSION['uid'])) {
    $my_uid = $_SESSION['uid'];
    
} else {
echo "Something wrong: 204";
exit;
}


// Validate PHPSESSID format
if (isset($_COOKIE['PHPSESSID']) && !preg_match('/^[a-zA-Z0-9\-]+$/', $_COOKIE['PHPSESSID'])) {
    unset($_COOKIE['PHPSESSID']);
}
include 'connect.php';
// Check if 'id' parameter is present
if (!isset($_GET['id'])) {
    echo "invalid ID";
    exit;
} else {
    $acc_id = strip_tags($_GET['id']);
}


$sql="SELECT * FROM beta_ban WHERE ip_or_acc = '$ip_address' OR ip_or_acc='$acc_id' LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows > 0){
    while($row=$result->fetch_assoc()){
        
    }
echo "Account Banned!";
exit;
}

$sql="SELECT * FROM beta_record WHERE ip = '$ip_address' AND date='$mydate' LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows > 0){
    while($row=$result->fetch_assoc()){
        
    }
exit;
}else{

$sql_inkk = $conn->prepare("INSERT into beta_record(ip, date) VALUES(?,?)");
$sql_inkk->bind_param("ss", $ip_address, $mydate);
$result_inkk=$sql_inkk->execute();
if ($result_inkk){}else{}

$sql_inkk = $conn->prepare("INSERT into beta_claim(b_acc, b_amount) VALUES(?,?)");
$sql_inkk->bind_param("ss", $acc_id, $amount);
$result_inkk=$sql_inkk->execute();
if ($result_inkk){}else{}

}



if (isset($_SESSION['ref'])) {
   $ccref = $_SESSION['ref'];
   if($ccref == ""){
     $myref= "";
   }else if($ccref == $acc_id){
     $myref= "";
   }else{
     $myref= $_SESSION['ref'];
   }
}else{
$myref= "";
}



$post_data = [
    'user' => $acc_id, //User account ID
    'api' => $api_key,
    'amount' => $amount, //Nano format
    'token' => $token, //TON, MAJOR, NOT, DOGS, JETTON, CATI ETC....
    'ref' => $myref, //Referral Account ID Optional
    'ref_amount' => $ref_reward, //Referral reward optional number only
    'pay' => 1
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://payment.leaks.work/faucet/v2.php");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

//Show Claim record
include 'claim_record.php';
?>
