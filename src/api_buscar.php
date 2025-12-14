<?php
$clientId = "98y626vhsstl7gqa7bnaxskh4vtqaq";
$token = "Bearer d7025qfhw713bxpde5g9u6h68p67ut";

$q = $_GET["q"] ?? "";
$q = trim($q);

if ($q === "") {
    echo json_encode([]);
    exit;
}

$query = 'search "' . addslashes($q) . '"; fields id, cover, name, platforms, first_release_date, involved_companies.company.name, involved_companies.developer; limit 20;';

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

$juegos = consultarIGDB("games", $query, $clientId, $token);

// Obtener portadas
$coverIds = array_filter(array_column($juegos, "cover"));
$portadas = [];
if (!empty($coverIds)) {
    $coverQuery = "fields id, url; where id = (" . implode(",", $coverIds) . ");";
    $portadas = consultarIGDB("covers", $coverQuery, $clientId, $token) ?? [];
}

// Obtener plataformas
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
    $plataformas = consultarIGDB("platforms", $platformQuery, $clientId, $token) ?? [];
}

// Mapear resultados
$datosJuegos = array_map(function ($juego) use ($portadas, $plataformas) {
    $portada = null;
    if (!empty($juego["cover"])) {
        $portada = array_filter($portadas, fn($p) => $p["id"] === $juego["cover"]);
        $portada = reset($portada);
    }

    $plataformasJuego = [];
    if (!empty($juego["platforms"])) {
        foreach ($juego["platforms"] as $pid) {
            foreach ($plataformas as $p) {
                if ($p["id"] === $pid) {
                    $plataformasJuego[] = $p["name"];
                }
            }
        }
    }

    $developer = null;
    if (!empty($juego["involved_companies"])) {
        foreach ($juego["involved_companies"] as $comp) {
            if (!empty($comp["developer"]) && isset($comp["company"]["name"])) {
                $developer = $comp["company"]["name"];
                break; // nos quedamos con la primera que sea developer
            }
        }
    }

    return [
        "id" => $juego["id"] ?? null,
        "name" => $juego["name"] ?? null,
        "fecha" => !empty($juego["first_release_date"]) ? date("d M Y", $juego["first_release_date"]) : null,
        "portadaUrl" => isset($portada["url"])
            ? "https:" . str_replace("t_thumb", "t_cover_big", $portada["url"])
            : null,
        "developer" => $developer,
        "plataformas" => $plataformasJuego
    ];
}, $juegos);

header("Content-Type: application/json");
echo json_encode($datosJuegos);
