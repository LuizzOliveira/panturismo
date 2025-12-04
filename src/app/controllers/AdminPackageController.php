<?php
class AdminPackageController extends BaseController
{
    private $packageModel;
    private $includeModel;

    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Proteção de login
        if (empty($_SESSION['admin_logged'])) {
            header("Location: " . BASE_URL . "/?page=login");
            exit;
        }

        $this->packageModel = $this->model("PackageModel");
        $this->includeModel = $this->model("PackageIncludeModel");
    }

    public function index()
    {
        $packages = $this->packageModel->getAll();
        $this->render("admin/packages/index", ['packages' => $packages]);
    }

    public function create()
    {
        $this->render("admin/packages/create");
    }

    public function store()
    {
        $id = $this->packageModel->create([
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'duration' => $_POST['duration'],
            'price' => $_POST['price']
        ]);

        if (!empty($_POST['includes'])) {
            foreach ($_POST['includes'] as $item) {
                if ($item !== "") {
                    $this->includeModel->create($id, $item);
                }
            }
        }

        header("Location: " . BASE_URL . "/?page=admin_packages&action=index");
        exit;
    }

    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id)
            exit("ID do pacote não fornecido.");

        $this->packageModel->update($id, [
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'duration' => $_POST['duration'],
            'price' => $_POST['price']
        ]);

        $this->includeModel->deleteByPackage($id);
        if (!empty($_POST['includes'])) {
            foreach ($_POST['includes'] as $item) {
                if ($item !== "") {
                    $this->includeModel->create($id, $item);
                }
            }
        }

        header("Location: " . BASE_URL . "/?page=admin_packages&action=index");
        exit;
    }
    public function edit()
    {
        if (!isset($_GET['id'])) {
            exit("ID do pacote não fornecido.");
        }

        $id = (int) $_GET['id'];
        $package = $this->packageModel->find($id);
        $includes = $this->includeModel->getByPackage($id);

        $this->render("admin/packages/edit", compact("package", "includes"));
    }

    public function delete()
    {
        if (!isset($_GET['id'])) {
            exit("ID do pacote não fornecido.");
        }

        $id = (int) $_GET['id'];
        $this->packageModel->delete($id);

        header("Location: " . BASE_URL . "/?page=admin_packages&action=index");
        exit;
    }

}
