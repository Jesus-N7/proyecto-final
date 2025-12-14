<?php
// Credenciales IGDB
$clientId = "98y626vhsstl7gqa7bnaxskh4vtqaq";
$token = "Bearer d7025qfhw713bxpde5g9u6h68p67ut";

// Consulta principal
$query = "fields id, rating, cover; where themes != null & rating != null & themes = [19]; sort rating desc; limit 6;";

// Función para hacer peticiones a IGDB
function consultarIGDB($endpoint, $query, $clientId, $token)
{
    $ch = curl_init("https://api.igdb.com/v4/$endpoint");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Client-ID: $clientId",
        "Authorization: $token",
        "Content-Type: text/plain"
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// Obtener juegos
$juegos = consultarIGDB("games", $query, $clientId, $token);

// Obtener portadas
$coverIds = array_column($juegos, "cover");
$coverQuery = "fields id, url; where id = (" . implode(",", $coverIds) . ");";
$portadas = consultarIGDB("covers", $coverQuery, $clientId, $token);

// Fusionar juegos
$datosJuegos = array_map(function ($juego) use ($portadas) {
    $portada = array_filter($portadas, fn($p) => $p["id"] === $juego["cover"]);
    $portada = reset($portada);

    return [
        "id" => $juego["id"] ?? null,
        "rating" => $juego["rating"],
        "portadaUrl" => isset($portada["url"]) ? "https:" . str_replace("t_thumb", "t_cover_big", $portada["url"]) : null
    ];
}, $juegos);

// Devolver como JSON
header("Content-Type: application/json");
echo json_encode($datosJuegos);
