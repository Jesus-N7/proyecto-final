<?php
$clientId = "98y626vhsstl7gqa7bnaxskh4vtqaq";
$token = "Bearer d7025qfhw713bxpde5g9u6h68p67ut";

$id = 136691;

$query = "fields id, name, summary; where id = $id;";

$ch = curl_init("https://api.igdb.com/v4/games");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Client-ID: $clientId",
    "Authorization: $token",
    "Content-Type: text/plain"
]);

$response = curl_exec($ch);
curl_close($ch);

header("Content-Type: application/json");
echo $response;
