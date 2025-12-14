<?php
// Credenciales IGDB
$clientId = "98y626vhsstl7gqa7bnaxskh4vtqaq";
$token = "Bearer d7025qfhw713bxpde5g9u6h68p67ut";

// Obtener momento actual
$momentoActual = time();

// Consulta principal
$query = "fields id, first_release_date, cover; where themes != null & themes = [19] & first_release_date != null & first_release_date > $momentoActual; sort first_release_date asc; limit 6;";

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

// Eliminar nulls y abortar si no hay portadas
$coverIds = array_filter($coverIds);
if (empty($coverIds)) {
    echo json_encode([]);
    exit;
}

$coverQuery = "fields id, url; where id = (" . implode(",", $coverIds) . ");";
$portadas = consultarIGDB("covers", $coverQuery, $clientId, $token);
if (!$portadas) $portadas = [];

// Mapear juegos
$datosJuegos = array_map(function ($juego) use ($portadas) {

    // Comprobar si existe la clave "cover"
    $coverId = $juego["cover"] ?? null;

    $portada = null;
    if ($coverId) {
        $portada = array_filter($portadas, fn($p) => $p["id"] === $coverId);
        $portada = reset($portada);
    }

    return [
        "id" => $juego["id"] ?? null,
        "portadaUrl" => isset($portada["url"]) ? "https:" . str_replace("t_thumb", "t_cover_big", $portada["url"]) : null,
        "fecha" => isset($juego["first_release_date"]) ? date("d M Y", $juego["first_release_date"]) : null
    ];
}, $juegos);


// 5. Devolver como JSON
header("Content-Type: application/json");
echo json_encode($datosJuegos);
