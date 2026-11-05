<?php

namespace App\Core;

use PDO;

class Model{
  protected PDO $db;

  public function __construct()
  {
    $database = new Database();
    $this->db = $database->connect();
  }
}