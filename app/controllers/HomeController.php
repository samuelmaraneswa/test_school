<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
  public function index()
  { 
    $data['activeMenu'] = 'home';

    $this->view('home/index', $data);
  }
}
