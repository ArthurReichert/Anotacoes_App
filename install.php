<?php
/**
 * Script de Instalação Automática
 * Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé
 * 
 * Execute este arquivo uma única vez para configurar o sistema
 * Acesse: http://localhost/portal-acoes-sociais/install.php
 */

// Configurar para exibir erros durante a instalação
ini_set('display_errors', 1);
error_reporting(E_ALL);

$step = $_GET['step'] ?? 1;
$message = '';
$error = '';

// Processar formulário
if ($_POST) {
    if ($step == 1) {
        // Validar configurações do banco
        $host = $_POST['host'] ?? 'localhost';
        $dbname = $_POST['dbname'] ?? 'portal_acoes_sociais';
        $username = $_POST['username'] ?? 'root';
        $password = $_POST['password'] ?? '';
        $jwt_secret = $_POST['jwt_secret'] ?? '';
        
        if (empty($jwt_secret)) {
            $error = 'Chave JWT é obrigatória!';
        } else {
            // Tentar conectar ao banco
            try {
                $dsn = "mysql:host=$host;charset=utf8mb4";
                $pdo = new PDO($dsn, $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Criar banco se não existir
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `$dbname`");
                
                // Executar script SQL
                $sql = file_get_contents(__DIR__ . '/database/schema.sql');
                $sql = str_replace('CREATE DATABASE IF NOT EXISTS portal_acoes_sociais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;', '', $sql);
                $sql = str_replace('USE portal_acoes_sociais;', '', $sql);
                
                $statements = explode(';', $sql);
                foreach ($statements as $statement) {
                    $statement = trim($statement);
                    if (!empty($statement)) {
                        $pdo->exec($statement);
                    }
                }
                
                // Criar arquivo de configuração
                $configContent = "<?php\n";
                $configContent .= "/**\n";
                $configContent .= " * Configuração do Banco de Dados\n";
                $configContent .= " * Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé\n";
                $configContent .= " * Gerado automaticamente em " . date('Y-m-d H:i:s') . "\n";
                $configContent .= " */\n\n";
                $configContent .= "// Configurações do banco de dados\n";
                $configContent .= "define('DB_HOST', '$host');\n";
                $configContent .= "define('DB_NAME', '$dbname');\n";
                $configContent .= "define('DB_USER', '$username');\n";
                $configContent .= "define('DB_PASS', '$password');\n";
                $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
                $configContent .= "// Configurações de segurança\n";
                $configContent .= "define('JWT_SECRET', '$jwt_secret');\n";
                $configContent .= "define('JWT_ALGORITHM', 'HS256');\n";
                $configContent .= "define('JWT_EXPIRATION', 3600); // 1 hora em segundos\n\n";
                $configContent .= "// Configurações gerais\n";
                $configContent .= "define('TIMEZONE', 'America/Sao_Paulo');\n";
                $configContent .= "date_default_timezone_set(TIMEZONE);\n\n";
                $configContent .= "// Configurações de CORS\n";
                $configContent .= "define('ALLOWED_ORIGINS', [\n";
                $configContent .= "    'http://localhost:3000',\n";
                $configContent .= "    'http://localhost:3001',\n";
                $configContent .= "    'http://127.0.0.1:3000',\n";
                $configContent .= "    'http://127.0.0.1:3001'\n";
                $configContent .= "]);\n\n";
                $configContent .= "// Configurações de erro\n";
                $configContent .= "ini_set('display_errors', 0);\n";
                $configContent .= "ini_set('log_errors', 1);\n";
                $configContent .= "error_reporting(E_ALL);\n";
                $configContent .= "?>";
                
                file_put_contents(__DIR__ . '/config/database.php', $configContent);
                
                $step = 2;
                $message = 'Instalação concluída com sucesso!';
                
            } catch (Exception $e) {
                $error = 'Erro na instalação: ' . $e->getMessage();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação - Portal de Ações Sociais</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #34495e;
        }
        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            background: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background: #2980b9;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #bee5eb;
        }
        .step {
            background: #e9ecef;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .credentials {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn-secondary {
            background: #6c757d;
            margin-top: 10px;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏛️ Portal de Ações Sociais Comunitárias</h1>
        <h2>Instalação do Sistema</h2>
        
        <?php if ($step == 1): ?>
            <div class="step">Passo 1 de 2: Configuração do Banco de Dados</div>
            
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="info">
                <strong>📋 Antes de continuar:</strong><br>
                • Certifique-se de que o MySQL está rodando<br>
                • Tenha as credenciais de acesso ao banco em mãos<br>
                • O usuário deve ter permissão para criar bancos de dados
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label for="host">Host do Banco de Dados:</label>
                    <input type="text" id="host" name="host" value="localhost" required>
                </div>
                
                <div class="form-group">
                    <label for="dbname">Nome do Banco de Dados:</label>
                    <input type="text" id="dbname" name="dbname" value="portal_acoes_sociais" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Usuário do Banco:</label>
                    <input type="text" id="username" name="username" value="root" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Senha do Banco:</label>
                    <input type="password" id="password" name="password" placeholder="Deixe vazio se não houver senha">
                </div>
                
                <div class="form-group">
                    <label for="jwt_secret">Chave Secreta JWT:</label>
                    <input type="text" id="jwt_secret" name="jwt_secret" value="<?= bin2hex(random_bytes(32)) ?>" required>
                    <small style="color: #666;">Esta chave será usada para assinar os tokens de autenticação. Mantenha-a segura!</small>
                </div>
                
                <button type="submit">🚀 Instalar Sistema</button>
            </form>
            
        <?php elseif ($step == 2): ?>
            <div class="step">Passo 2 de 2: Instalação Concluída</div>
            
            <?php if ($message): ?>
                <div class="success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            
            <div class="credentials">
                <h3>🔐 Credenciais de Acesso</h3>
                <p><strong>Email:</strong> admin@portalacoes.com</p>
                <p><strong>Senha:</strong> password</p>
                <p><em>⚠️ Altere essas credenciais após o primeiro login!</em></p>
            </div>
            
            <div class="info">
                <h3>✅ Sistema instalado com sucesso!</h3>
                <p><strong>O que foi criado:</strong></p>
                <ul>
                    <li>✅ Banco de dados configurado</li>
                    <li>✅ Tabelas criadas</li>
                    <li>✅ Dados de exemplo inseridos</li>
                    <li>✅ Arquivo de configuração gerado</li>
                    <li>✅ Usuário administrador criado</li>
                </ul>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="test/test_api.php" style="display: inline-block; background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 5px;">
                    🧪 Testar API
                </a>
                <a href="public/index.php" style="display: inline-block; background: #17a2b8; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 5px;">
                    👁️ Ver Eventos Públicos
                </a>
            </div>
            
            <div class="info" style="margin-top: 30px;">
                <h3>🚀 Próximos Passos:</h3>
                <ol>
                    <li><strong>Teste a API:</strong> Clique no botão "Testar API" acima</li>
                    <li><strong>Integre com React:</strong> Use os endpoints documentados no README.md</li>
                    <li><strong>Personalize:</strong> Modifique o código conforme suas necessidades</li>
                    <li><strong>Segurança:</strong> Em produção, altere as credenciais padrão</li>
                </ol>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button onclick="window.location.href='install.php?delete=1'" class="btn-secondary" style="background: #dc3545;">
                    🗑️ Remover Instalador (Recomendado)
                </button>
            </div>
        <?php endif; ?>
    </div>
    
    <?php
    // Remover instalador se solicitado
    if (isset($_GET['delete']) && $_GET['delete'] == '1') {
        if (file_exists(__FILE__)) {
            unlink(__FILE__);
            echo "<script>alert('Instalador removido com sucesso!'); window.location.href='public/index.php';</script>";
        }
    }
    ?>
</body>
</html>

