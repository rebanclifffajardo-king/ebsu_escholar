<?php
//echo requestKey();
function requestKeySMS(){

    $ch = curl_init();

    $parameters = array(
        'email' => 'ebsu2@davaocity.gov.ph',
        'password' => 'EBSU@2024', 
    ); 
    $data = http_build_query($parameters);

    $url = "https://ebsumsg3.azurewebsites.net/api/loginController". '?' . $data;

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, 0);  
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    

    $response = curl_exec($ch);

    if($e = curl_error($ch)){
        echo $e;
    }else{
    return fetchJson(html_entity_decode($response));
    }

    curl_close($ch);

}

function requestKey(){

    $ch = curl_init();

    $parameters = array(
        'email' => 'ebsu2@davaocity.gov.ph',
        'password' => 'EBSU@2024', 
    ); 
    $data = http_build_query($parameters);

    $url = "https://ebsumsg3.azurewebsites.net/api/loginController". '?' . $data;

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, 0);  
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    

    $response = curl_exec($ch);

    if($e = curl_error($ch)){
        echo $e;
    }else{
    return fetchJson(html_entity_decode($response));
    }

    curl_close($ch);

}


function fetchJson($response){
    $importArray =json_decode($response);
    //var_dump($importArray);
     return $importArray->token;  
}
?>