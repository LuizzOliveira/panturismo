<?php
// Configurações de Conexão com o Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'sua_senha_aqui'); // Altere para a sua senha
define('DB_NAME', 'panturismo');

// Configurações de URL Base
define('BASE_URL', 'http://localhost/panturismo'); // Altere se necessário

// Configurações de Debug
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
?>
