<?php

//sendSMSNotif('sms message with priority','09199130895');

function sendSMSNotif($message,$phone){

     /* commented first to reserve slots since this is still on testing */
 
$ch = curl_init();

 

$url = "https://semaphore.co/api/v4/messages"; //"https://semaphore.co/api/v4/messages";

$parameters = array(
    'apikey' => 'd7ce786318b2180fae64fd21e22cf3f3', //eappoint: 4d3ec21e1b6dba8191501aa5b300547e //escholar: d7ce786318b2180fae64fd21e22cf3f3
    'number' => $phone,
    'message' => $message,  
    'sendername' => 'eScholar',  
);
$data = http_build_query($parameters);


curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if($e = curl_error($ch)){
    echo $e;
}else{

    $decoded = json_decode($response);
    $encoded = json_encode($decoded);
 //  print_r($decoded);
    // print_r($encoded);
     
  //  echo ($decoded);

}

curl_close($ch);
 

}
 /**/

?>