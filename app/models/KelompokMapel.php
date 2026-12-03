<?php

namespace App\Models;

use PDO;

class KelompokMapel
{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function getAll()
  {
    $stmt = $this->db->prepare("select * from kelompok_mata_pelajaran");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
