<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/Response.php';

function authenticate() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    
    if (empty($authHeader) || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        Response::unauthorized('Token de acesso não fornecido');
    }
    
    $token = $matches[1];
    $payload = json_decode(base64_decode($token), true);
    
    if (!$payload || !isset($payload['user_id']) || $payload['exp'] < time()) {
        Response::unauthorized('Token inválido ou expirado');
    }
    
    return $payload;
}

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getInstance();

try {
    switch ($method) {
        case 'GET':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $stmt = $db->query("SELECT e.*, o.nome as organizador_nome FROM eventos e INNER JOIN organizadores o ON e.organizador_id = o.id WHERE e.id = ? AND e.ativo = 1", [$id]);
                $evento = $stmt->fetch();
                if (!$evento) Response::notFound('Evento não encontrado');
                Response::success($evento);
            } else {
                $stmt = $db->query("SELECT e.*, o.nome as organizador_nome FROM eventos e INNER JOIN organizadores o ON e.organizador_id = o.id WHERE e.ativo = 1 ORDER BY e.data_evento ASC");
                Response::success($stmt->fetchAll());
            }
            break;
            
        case 'POST':
            $user = authenticate();
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['titulo']) || !isset($input['data_evento']) || !isset($input['hora_evento']) || !isset($input['local_evento'])) {
                Response::error('Dados obrigatórios: titulo, data_evento, hora_evento, local_evento', 400);
            }
            
            $stmt = $db->query("INSERT INTO eventos (titulo, descricao, data_evento, hora_evento, local_evento, organizador_id) VALUES (?, ?, ?, ?, ?, ?)", [
                $input['titulo'],
                $input['descricao'] ?? '',
                $input['data_evento'],
                $input['hora_evento'],
                $input['local_evento'],
                $user['user_id']
            ]);
            
            $eventoId = $db->lastInsertId();
            $stmt = $db->query("SELECT e.*, o.nome as organizador_nome FROM eventos e INNER JOIN organizadores o ON e.organizador_id = o.id WHERE e.id = ?", [$eventoId]);
            Response::success($stmt->fetch(), 'Evento criado com sucesso', 201);
            break;
            
        case 'PUT':
            $user = authenticate();
            $id = $_GET['id'] ?? null;
            if (!$id) Response::error('ID do evento é obrigatório', 400);
            
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) Response::error('Dados JSON inválidos', 400);
            
            $campos = [];
            $valores = [];
            
            if (isset($input['titulo'])) { $campos[] = "titulo = ?"; $valores[] = $input['titulo']; }
            if (isset($input['descricao'])) { $campos[] = "descricao = ?"; $valores[] = $input['descricao']; }
            if (isset($input['data_evento'])) { $campos[] = "data_evento = ?"; $valores[] = $input['data_evento']; }
            if (isset($input['hora_evento'])) { $campos[] = "hora_evento = ?"; $valores[] = $input['hora_evento']; }
            if (isset($input['local_evento'])) { $campos[] = "local_evento = ?"; $valores[] = $input['local_evento']; }
            
            if (empty($campos)) Response::error('Nenhum campo para atualizar', 400);
            
            $valores[] = $id;
            $valores[] = $user['user_id'];
            $stmt = $db->query("UPDATE eventos SET " . implode(', ', $campos) . " WHERE id = ? AND organizador_id = ? AND ativo = 1", $valores);
            
            if ($stmt->rowCount() === 0) Response::error('Evento não encontrado ou sem permissão', 404);
            
            $stmt = $db->query("SELECT e.*, o.nome as organizador_nome FROM eventos e INNER JOIN organizadores o ON e.organizador_id = o.id WHERE e.id = ?", [$id]);
            Response::success($stmt->fetch(), 'Evento atualizado com sucesso');
            break;
            
        case 'DELETE':
            $user = authenticate();
            $id = $_GET['id'] ?? null;
            if (!$id) Response::error('ID do evento é obrigatório', 400);
            
            $stmt = $db->query("UPDATE eventos SET ativo = 0 WHERE id = ? AND organizador_id = ? AND ativo = 1", [$id, $user['user_id']]);
            
            if ($stmt->rowCount() === 0) Response::error('Evento não encontrado ou sem permissão', 404);
            
            Response::success(null, 'Evento excluído com sucesso');
            break;
            
        default:
            Response::methodNotAllowed();
    }
} catch (Exception $e) {
    Response::error('Erro interno do servidor');
}
?>
