<?php
require_once("../../verifyemail/requestkey.php");  
//sendSMSNotif('sms message with priority','09199130895');

function sendSMSNotif($message,$phone){
    $ch = curl_init();
    $url = "https://ebsumsg3.azurewebsites.net/api/smsController";
    $parameters = array(
        'tk' => checkExistKey(),
        'nos' => $phone,
        'msg' =>  $message,
        ); 
    
    $data = http_build_query($parameters);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    
    $response = curl_exec($ch);
    
    if($e = curl_error($ch)){
    echo $e;
    } 
    
    curl_close($ch);
}

 

?>