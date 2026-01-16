<?php

$ch = curl_init();

$url = "http://127.0.0.1:5000/result";   

$parameters = array(
    'course' => 'Bachelor in Secondary Education Major in English', 
    'school' => 'Holy Cross of Davao College',
    'district' => 'District 3',  
    'indigent' => 'Yes',  
    'pwd' => 'No'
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
   // print_r($decoded);
    print_r($encoded);
     
    //echo ($decoded);

}

curl_close($ch);
 
 
 

?>