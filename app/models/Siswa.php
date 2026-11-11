<?php

namespace App\Models;

use PDO;

class Siswa{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function findByUserId(int $id){
    $sql = "select * from siswa where user_id = :user_id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'user_id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function generateNIS($prefix){
    return "NIS001";
  }
}