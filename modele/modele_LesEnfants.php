<?php

function getLesEnfant(){
    $lesEnfant = file_get_contents("http://localhost:8080/enfant/enfants");
    $json = json_decode($lesEnfant,true);

    return $json;
}


function modifierEnfant($id,$data){

    $path = curl_init("http://localhost:8080/enfant/modifier/".$id);
    
    $jsonData = json_encode($data);
        //demander la requette
        curl_setopt($path, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($path, CURLOPT_CUSTOMREQUEST, "PUT"); // Méthode POST
        curl_setopt($path, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
]);
        curl_setopt($path, CURLOPT_POSTFIELDS, $jsonData); // Le corps de la requête

// Exécuter la requête
$response = curl_exec($path);
if (curl_errno($path)) {
        echo 'Erreur cURL : ' . curl_error($path);
    }
curl_close($path);

return $response;
    


}

function chercherEnfant($id){

    $url = file_get_contents("http://localhost:8080/enfant/".$id);
    $json = json_decode($url, true);

    return $json;
}