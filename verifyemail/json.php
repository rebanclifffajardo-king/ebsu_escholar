<?php 
$decoded = html_entity_decode('{
    "userId": "65cb18ac384a9b4f21ee9aa8",
    "fullname": "EBSU USER 2",
    "image": "",
    "office": "EBSU",
    "role": null,
    "email": "ebsu2@davaocity.gov.ph",
    "ip": "192.168.0.158",
    "location": null,
    "tkform": null,
    "signature": null,
    "odate": null,
    "mlocation": "N",
    "useragent": null,
    "_id": "65d1ef6fc350487cea3728dd",
    "ldate": "2024-02-18T11:52:15.488Z",
    "token": "076a414d25fc181372d801077bb50f0a3ee3d4ec0e7b35d4ae44e909daf23d45",
    "__v": 0
}');
//var_dump($decoded); 
$importArray =json_decode($decoded);
var_dump($importArray); 
echo "token: ".$importArray->token;  
//var_dump($importArray->{'token'}); 
/*

for($x = 0; $x < count($importArray); $x++)
    {
        if(isset($importArray[$x]))
        {
            $token = $importArray[$x]->token; 

            echo "token: ".$token;
            
            
        } 
    }
*/
?>