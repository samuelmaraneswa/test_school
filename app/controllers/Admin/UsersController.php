<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use PDO;

class UsersController extends Controller{
  
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    if (!isset($_SESSION['user_id'])) {
      header('Location: ' . BASE_URL . '/auth');
      exit;
    }
  }

  public function index()
  {
    $userModel = $this->model('User');
    $data['total'] = $userModel->getTotalUsers();

    $this->dashboardView('admin/users/index', $data);
  }
}