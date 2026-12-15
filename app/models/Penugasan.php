<?php

namespace App\Models;

use PDO;

class Penugasan
{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function getAll()
  {
    $stmt = $this->db->prepare("select * from jenis_penugasan");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getAllWithoutPagination()
  {
    $stmt = $this->db->prepare("select * from jenis_penugasan");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
