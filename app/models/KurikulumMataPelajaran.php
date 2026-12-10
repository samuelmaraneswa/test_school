<?php

namespace App\Models;

use PDO;

class KurikulumMataPelajaran{
  private $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function getByKurikulumAndTingkat(int $kurikulumId, string $tingkat)
  {
    $sql = "select kmp.mata_pelajaran_id, mp.nama from kurikulum_mata_pelajaran kmp join mata_pelajaran mp on kmp.mata_pelajaran_id = mp.id where kmp.kurikulum_id = :kurikulum_id and kmp.tingkat = :tingkat order by mp.nama ASC";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':kurikulum_id', $kurikulumId, PDO::PARAM_INT);
    $stmt->bindValue(':tingkat', $tingkat);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}