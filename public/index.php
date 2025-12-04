<?php
// Define o diretório raiz do projeto
define('ROOT_PATH', dirname(__DIR__));

// Inclui a configuração do banco de dados e outras configurações
require_once ROOT_PATH . '/config/database.php';

// Função de autoload para carregar classes automaticamente
spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = ROOT_PATH . '/app/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Roteamento Simples
$request_uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = explode('/', $request_uri);

// Remove o nome do diretório do projeto se estiver presente (ex: /panturismo/controller/action)
// Isso é necessário para simular um ambiente de servidor virtual host
$project_dir = basename(ROOT_PATH);
if (!empty($segments[0]) && $segments[0] === $project_dir) {
    array_shift($segments);
}

// O primeiro segmento é o controlador, o segundo é a ação
$controller_name = !empty($segments[0]) ? ucfirst(strtolower($segments[0])) . 'Controller' : 'HomeController';
$action_name = !empty($segments[1]) ? strtolower($segments[1]) . 'Action' : 'indexAction';

// Define o namespace completo do controlador
$controller_class = 'controllers\\' . $controller_name;

// Verifica se a classe do controlador existe
if (class_exists($controller_class)) {
    $controller = new $controller_class();

    // Verifica se o método (ação) existe no controlador
    if (method_exists($controller, $action_name)) {
        // Pega os parâmetros restantes (a partir do terceiro segmento)
        $params = array_slice($segments, 2);
        // Chama a ação com os parâmetros
        call_user_func_array([$controller, $action_name], $params);
    } else {
        // Ação não encontrada
        header("HTTP/1.0 404 Not Found");
        echo "Ação '{$action_name}' não encontrada no controlador '{$controller_name}'.";
    }
} else {
    // Controlador não encontrado
    // Redireciona para o controlador Home se não for encontrado
    if ($controller_name !== 'HomeController') {
        // Tenta carregar o controlador Home
        $home_controller_class = 'controllers\\HomeController';
        if (class_exists($home_controller_class)) {
            $controller = new $home_controller_class();
            if (method_exists($controller, 'indexAction')) {
                $controller->indexAction();
                exit;
            }
        }
    }

    header("HTTP/1.0 404 Not Found");
    echo "Controlador '{$controller_name}' não encontrado.";
}
?>
