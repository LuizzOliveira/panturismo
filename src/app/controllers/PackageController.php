<?php
class PackageController extends BaseController
{
    private $packageModel;

    public function __construct()
    {
        $this->packageModel = $this->model("PackageModel");
    }

    // Página principal de pacotes (index)
    public function index()
    {
        $packages = $this->packageModel->getAllPackages();
        $this->render("pacotes/index", ["packages" => $packages]);
    }

    // Pacotes prontos
    public function prontos()
    {
        $packages = $this->packageModel->getAllPackages();
        $this->render("pacotes/prontos", ["packages" => $packages]);
    }
}
