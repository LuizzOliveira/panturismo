<?php
class AdminController extends BaseController
{
    public function __construct()
    {
        // Protege todas as ações do admin
        if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
            header("Location: " . BASE_URL . "/?page=login");
            exit;
        }
    }

    public function index()
    {
        if (!isset($_SESSION['admin_logged'])) {
            header("Location: " . BASE_URL . "/?page=login");
            exit;
        }

        $this->adminView('dashboard', [
            'admin' => 'Administrador'
        ]);
    }

    public function login()
    {
        $this->adminView('login');
    }
}
