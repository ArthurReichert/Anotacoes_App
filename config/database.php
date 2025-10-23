<?php
/**
 * Configuração do Banco de Dados
 * Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé
 */

// Configurações do banco de dados - Altere conforme necessário
define('DB_HOST', 'localhost');
define('DB_NAME', 'portal_acoes_sociais');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações de segurança
define('JWT_SECRET', 'sua_chave_secreta_jwt_aqui_mude_em_producao');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 3600); // 1 hora em segundos

// Configurações gerais
define('TIMEZONE', 'America/Sao_Paulo');
date_default_timezone_set(TIMEZONE);

// Configurações de CORS
define('ALLOWED_ORIGINS', [
    'http://localhost:3000',
    'http://localhost:3001',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:3001'
]);

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
?>

