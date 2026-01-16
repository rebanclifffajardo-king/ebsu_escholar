<?php

$ch = curl_init();

 

//$url = "http://127.0.0.1:5000/result";  
$url = "rayedban.pythonanywhere.com";  

$parameters = array(
    'age' => '19', //eappoint: 4d3ec21e1b6dba8191501aa5b300547e //escholar: d7ce786318b2180fae64fd21e22cf3f3
    'w_class' => '0',
    'edu' => '1',  
    'martial_stat' => '2',  
    'occup' => '1',  
    'relation' => '0',  
    'race' => '4',  
    'gender' => '1',  
    'c_gain' => '10000',  
    'c_loss' => '2000',  
    'hours_per_week' => '40',  
    'native-country' => '29',   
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
    print_r($decoded);
    print_r($encoded);
     
    //echo ($decoded);

}

curl_close($ch);
 
 
 

?>