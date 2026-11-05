<?php

namespace App\Core;
use App\Models\User;
use PDO;

class Controller
{
  protected $sharedData = [];
  protected PDO $pdo;

  public function __construct()
  {
    $database = new Database;
    $this->pdo = $database->connect();
    
    if(isset($_SESSION['user_id'])){
      $userModel = new User();
      $this->sharedData['authUser'] = $userModel->findById($_SESSION['user_id']);
    }
  }

  public function model(string $model)
  {
    $modelClass = "App\\Models\\{$model}";

    return new $modelClass();
  }

  protected function view(string $view, array $data = []): void
  {
    $data = array_merge($this->sharedData, $data);

    extract($data);

    require_once "../app/views/layouts/header.php";
    require_once "../app/views/$view.php";
    require_once "../app/views/layouts/footer.php";
  }

  protected function dashboardView(string $view, array $data = []): void
  {
    $data = array_merge($this->sharedData, $data);

    extract($data);

    require_once "../app/views/layouts/admin/header.php";
    require_once "../app/views/$view.php";
    require_once "../app/views/layouts/admin/footer.php";
  }

  protected function authView(string $view, array $data = []): void
  {
    $data = array_merge($this->sharedData, $data);
    
    extract($data);

    require_once "../app/views/layouts/auth/header.php";
    require_once "../app/views/$view.php";
    require_once "../app/views/layouts/auth/footer.php";
  }
}