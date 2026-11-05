<?php
namespace App\Controllers\TU;

use App\Core\Controller;

class DashboardController extends Controller{
  public function index()
  {
    if(!isset($_SESSION['user_id'])){
      header('Location: ' . BASE_URL . '/auth');
      exit;
    }

    $this->dashboardView('tu/dashboard');
  }
}