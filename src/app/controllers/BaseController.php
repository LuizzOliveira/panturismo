<?php
class BaseController
{
    protected $data = [];

    protected function setData($key, $value)
    {
        $this->data[$key] = $value;
    }

    // Para views públicas (site)
    public function render($view, $data = [])
    {
        extract($data);
        $viewPath = APP_PATH . "/views/pages/{$view}.php";
        if (!file_exists($viewPath)) {
            die("View não encontrada: {$viewPath}");
        }
        include $viewPath;
    }

    // Para views administrativas
    protected function adminView($view, $data = [])
    {
        extract($data);
        $viewPath = VIEWS_PATH . "/pages/admin/{$view}.php";
        if (!file_exists($viewPath)) {
            die("Admin view não encontrada: {$viewPath}");
        }
        include $viewPath;
    }

    public function model($model)
    {
        require_once APP_PATH . '/models/BaseModel.php';
        require_once APP_PATH . '/models/' . $model . '.php';
        return new $model();
    }
}
