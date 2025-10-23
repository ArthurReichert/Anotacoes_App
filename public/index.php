<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/Response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::methodNotAllowed();
}

try {
    $db = Database::getInstance();
    $sql = "SELECT e.*, o.nome as organizador_nome 
            FROM eventos e 
            INNER JOIN organizadores o ON e.organizador_id = o.id 
            WHERE e.ativo = 1 AND o.ativo = 1 
            ORDER BY e.data_evento ASC, e.hora_evento ASC";
    
    $stmt = $db->query($sql);
    $eventos = $stmt->fetchAll();
    
    $eventosFormatados = array_map(function($evento) {
        return [
            'id' => $evento['id'],
            'titulo' => $evento['titulo'],
            'descricao' => $evento['descricao'],
            'data_evento' => $evento['data_evento'],
            'hora_evento' => substr($evento['hora_evento'], 0, 5),
            'local_evento' => $evento['local_evento'],
            'organizador_nome' => $evento['organizador_nome'],
            'data_formatada' => date('d/m/Y', strtotime($evento['data_evento'])),
            'hora_formatada' => date('H:i', strtotime($evento['hora_evento']))
        ];
    }, $eventos);
    
    Response::success([
        'eventos' => $eventosFormatados,
        'total' => count($eventosFormatados)
    ]);
    
} catch (Exception $e) {
    Response::error('Erro interno do servidor');
}
?>
