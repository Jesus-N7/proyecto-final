<?php
require_once __DIR__ . '/../src/init.php';
require_once __DIR__ . '/../config/conexion_db.php';

$db = conectar();

$usuarioId = $_SESSION['usuario']['id'] ?? null;
$gameId    = $_POST['game_id'] ?? null;
$accion    = $_POST['accion'] ?? 'insertar';

if (!$usuarioId) {
    echo json_encode(['success' => false, 'error' => 'Usuario no logeado']);
    exit;
}

try {
    if ($accion === 'consultar') {
        $stmt = $db->prepare("SELECT game_id FROM pendientes WHERE usuario_id = ?");
        $stmt->execute([$usuarioId]);
        $pendientes = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo json_encode(['success' => true, 'pendientes' => $pendientes]);
        exit;
    } elseif ($accion === 'insertar' && $gameId) {
        $stmt = $db->prepare("INSERT IGNORE INTO pendientes (usuario_id, game_id) VALUES (?, ?)");
        $stmt->execute([$usuarioId, $gameId]);
    } elseif ($accion === 'borrar' && $gameId) {
        $stmt = $db->prepare("DELETE FROM pendientes WHERE usuario_id = ? AND game_id = ?");
        $stmt->execute([$usuarioId, $gameId]);
    }

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
