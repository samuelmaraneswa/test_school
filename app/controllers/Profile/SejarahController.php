<?php

namespace App\Controllers\Profile;
use App\Core\Controller;

class SejarahController extends Controller{

  public function index()
  {
    $data['activeMenu'] = 'profile';

    $this->view('profile/sejarah/index', $data);
  }
}