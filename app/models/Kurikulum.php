<?php

namespace App\Models;

use PDO;

class Kurikulum{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function getAll()
  {
    $stmt = $this->db->prepare("select * from kurikulum");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}