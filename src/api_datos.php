<?php
header("Content-Type: application/json");

// Credenciales IGDB
$clientId = "98y626vhsstl7gqa7bnaxskh4vtqaq";
$token = "Bearer d7025qfhw713bxpde5g9u6h68p67ut";

// Obtener ID
$id = intval($_GET['id'] ?? 0);

// Consulta principal
$queryBase = "
    fields id, cover, name, summary,
           involved_companies.company.name,
           involved_companies.developer,
           first_release_date,
           genres,
           platforms,
           rating;
";

// Query según ID
$query = $id > 0
    ? $queryBase . " where id = $id;"
    : $queryBase . " where themes = [19];";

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
    return json_decode($response, true) ?: [];
}

// Consulta juegos
$juegos = consultarIGDB("games", $query, $clientId, $token);

// Portadas
$coverIds = array_filter(array_column($juegos, "cover"));
$portadas = [];
if (!empty($coverIds)) {
    $coverQuery = "fields id, url; where id = (" . implode(",", $coverIds) . ");";
    $portadas = consultarIGDB("covers", $coverQuery, $clientId, $token);
}

// Plataformas
$platformIds = [];
foreach ($juegos as $j) {
    if (!empty($j["platforms"])) {
        $platformIds = array_merge($platformIds, $j["platforms"]);
    }
}
$platformIds = array_unique($platformIds);
$plataformas = [];
if (!empty($platformIds)) {
    $platformQuery = "fields id, name; where id = (" . implode(",", $platformIds) . ");";
    $plataformas = consultarIGDB("platforms", $platformQuery, $clientId, $token);
}

// Géneros
$genresId = [];
foreach ($juegos as $j) {
    if (!empty($j["genres"])) {
        $genresId = array_merge($genresId, $j["genres"]);
    }
}
$genresId = array_unique($genresId);
$genres = [];
if (!empty($genresId)) {
    $genresQuery = "fields id, name; where id = (" . implode(",", $genresId) . ");";
    $genres = consultarIGDB("genres", $genresQuery, $clientId, $token);
}

// Fusionar datos
$datosJuegos = array_map(function ($juego) use ($portadas, $plataformas, $genres) {
    // Portada
    $portadaUrl = null;
    if (!empty($juego["cover"])) {
        $p = array_filter($portadas, fn($x) => ($x["id"] ?? 0) === $juego["cover"]);
        $portada = reset($p) ?: [];
        $portadaUrl = isset($portada["url"]) ? "https:" . $portada["url"] : null;
    }

    // Plataformas
    $plataformasJuego = [];
    foreach (($juego["platforms"] ?? []) as $pid) {
        foreach ($plataformas as $p) {
            if (($p["id"] ?? 0) === $pid) $plataformasJuego[] = $p["name"] ?? null;
        }
    }

    // Géneros
    $genresJuego = [];
    foreach (($juego["genres"] ?? []) as $gid) {
        foreach ($genres as $g) {
            if (($g["id"] ?? 0) === $gid) $genresJuego[] = $g["name"] ?? null;
        }
    }

    // Developer
    $developer = null;
    foreach (($juego["involved_companies"] ?? []) as $comp) {
        if (!empty($comp["developer"]) && !empty($comp["company"]["name"])) {
            $developer = $comp["company"]["name"];
            break;
        }
    }

    return [
        "id" => $juego["id"] ?? null,
        "name" => $juego["name"] ?? "",
        "summary" => $juego["summary"] ?? "",
        "fecha" => !empty($juego["first_release_date"]) ? date("d M Y", $juego["first_release_date"]) : null,
        "developer" => $developer,
        "rating" => $juego["rating"] ?? null,
        "portadaUrl" => isset($portada["url"]) ? "https:" . str_replace("t_thumb", "t_cover_big", $portada["url"]) : null,
        "plataformas" => $plataformasJuego,
        "genres" => $genresJuego
    ];
}, $juegos);

// Devolver JSON
echo json_encode($id > 0 ? ($datosJuegos[0] ?? []) : $datosJuegos);
