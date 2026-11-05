<?php

namespace App\Controllers\Admin;

use App\Core\Controller;

class ArtikelsController extends Controller
{
  public function index()
  {
    if (!isset($_SESSION['user_id'])) {
      header('Location: ' . BASE_URL . '/auth');
      exit;
    }

    $this->dashboardView('admin/artikels/index');
  }
}
