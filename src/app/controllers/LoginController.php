<?php
class LoginController extends BaseController
{
    public function index()
    {
        $this->adminView('login');
    }

    public function auth()
    {
        $user = $_POST['user'] ?? '';
        $pass = $_POST['password'] ?? '';

        // Login fixo por enquanto
        if ($user === "admin" && $pass === "123") {
            $_SESSION['admin_logged'] = true;

            // Redireciona para dashboard admin
            header("Location: " . BASE_URL . "/?page=admin");
            exit;
        }

        // Login errado
        $_SESSION['admin_error'] = "Usuário ou senha incorretos";
        header("Location: " . BASE_URL . "/?page=login");
        exit;
    }

    public function logout()
    {
        session_destroy();
        header("Location: " . BASE_URL . "/?page=login");
        exit;
    }
}

