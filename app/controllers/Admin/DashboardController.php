<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

class DashboardController extends Controller
{
  public function index()
  {
    AuthMiddleware::handle();

    RoleMiddleware::handle('admin');

    $this->dashboardView('admin/dashboard');
  }
}