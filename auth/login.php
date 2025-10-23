<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/Response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['email']) || !isset($input['senha'])) {
        Response::error('Email e senha são obrigatórios', 400);
    }
    
    $db = Database::getInstance();
    $stmt = $db->query("SELECT id, nome, email, senha FROM organizadores WHERE email = ? AND ativo = 1", [$input['email']]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($input['senha'], $user['senha'])) {
        Response::error('Credenciais inválidas', 401);
    }
    
    // JWT simples
    $payload = base64_encode(json_encode([
        'user_id' => $user['id'],
        'email' => $user['email'],
        'nome' => $user['nome'],
        'exp' => time() + 3600
    ]));
    
    Response::success([
        'token' => $payload,
        'user' => [
            'id' => $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email']
        ]
    ], 'Login realizado com sucesso');
    
} catch (Exception $e) {
    Response::error('Erro interno do servidor');
}
?>
