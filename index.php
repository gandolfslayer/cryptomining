<?php
session_start();
include 'setting.php';
include 'connect.php';

$ref_user = isset($_GET['ref']) ? $_GET['ref'] : "";
$_SESSION['ref'] = $ref_user;

$main_uid = rand(100000,9999999);
$_SESSION['uid'] = $main_uid;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Test Miner</title>
  <link rel="shortcut icon" href="logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <style><?php include 'css.php';?></style>
</head>
<body>
<div class="container">
<div class="text-center">
<h1>Test Miner (TonPay) script</h1>
<p>A test version of TonPay crypto faucet script, using PHP, MyPhpAdmin, Javascript. instant pay direct to <a href="https://payment.leaks.work/" target="_blank">TonPay wallet.</a></p>
</div>

<div id="mine" class="form">
<center><img src="logo.png" class="miner_pic" alt="TonPay"></center>
  <b><small>TonPay Account ID</small></b>
  <input type="text" id="acc_id" name="title" class="inp11" value="5950-492-7492" minlength="14" maxlength="15" placeholder="0000-0000-0000" required>
  
  <input type="submit" onclick="myyy()" class="btn btn-primary inp22" name="save_faucet" value="Start miner">
</div>
<div id="minerz">
<?php
include 'claim_record.php';
?>

</div>


</div>
<script>
var vvv = '<div style="overflow:hidden;"><center><img src="logo.png" class="miner_pic"><h2 id="reward" class="mine_num">Miner start..</h2><br><br></center></div>';
function myyy(){
var ddd = document.getElementById('mine');
var www = document.getElementById('acc_id').value;
if(www == ""){
  alert('Enter your Account ID');
  return
}else{
//window.open('https://logs.leaks.work/ad.php','_blank');
ddd.innerHTML= vvv;
edii();
hhh(www);
}
}

function hhh(sss){
setInterval(() => {
    myform('mine.php?id=' + sss, 'minerz');
  }, 62000);
}

function ccc(){
alert(1);
}
function edii() {
  const ddd = document.getElementById('reward');
  let currentReward = 0;
  const rewardPerSecond = <?php echo (int)$amount; ?> / 25;

  setInterval(() => {
    currentReward += rewardPerSecond;
    ddd.innerHTML = (currentReward / 1_000_000_000).toFixed(9);
  }, 200);
}
function myform(sss, fff) {
  var target = document.getElementById(fff);
  var xhr = new XMLHttpRequest();
  xhr.open("GET", sss, true);
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      var target = document.getElementById(fff);
      if (target) {
        target.innerHTML = xhr.responseText;
        var scripts = target.getElementsByTagName("script");
        for (var i = 0; i < scripts.length; i++) {
          eval(scripts[i].innerText); // Use with caution!
        }
      }
    }
  };
  xhr.send();
}
function relo(){
window.location.reload();
}
</script>
</body></html>