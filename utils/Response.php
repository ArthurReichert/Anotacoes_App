<?php
class Response {
    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        self::setCorsHeaders();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function success($data = null, $message = 'Sucesso', $statusCode = 200) {
        $response = ['success' => true, 'message' => $message];
        if ($data !== null) $response['data'] = $data;
        self::json($response, $statusCode);
    }
    
    public static function error($message = 'Erro interno do servidor', $statusCode = 500, $errors = null) {
        $response = ['success' => false, 'message' => $message];
        if ($errors !== null) $response['errors'] = $errors;
        self::json($response, $statusCode);
    }
    
    public static function unauthorized($message = 'Não autorizado') {
        self::error($message, 401);
    }
    
    public static function notFound($message = 'Recurso não encontrado') {
        self::error($message, 404);
    }
    
    public static function methodNotAllowed($message = 'Método não permitido') {
        self::error($message, 405);
    }
    
    private static function setCorsHeaders() {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if (in_array($origin, ALLOWED_ORIGINS)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Credentials: true');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
?>
