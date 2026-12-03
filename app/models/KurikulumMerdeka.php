<?php

namespace App\Models;

use PDO;

class KurikulumMerdeka{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  // public function cekUniqueStruktur(int $kurikulumId, int $mapelId, string $tingkat)
  // {
  //   $stmt = $this->db->prepare("select count(*) from kurikulum_mata_pelajaran where kurikulum_id = :kurikulum_id and mata_pelajaran_id = :mata_pelajaran_id and tingkat = :tingkat");

  //   $stmt->execute([
  //     'kurikulum_id' => $kurikulumId, 
  //     'mata_pelajaran_id' => $mapelId,
  //     'tingkat' => $tingkat,
  //   ]);

  //   return $stmt->fetchColumn() > 0;
  // }

  public function cekUniqueStruktur(int $kurikulumId, int $mapelId, string $tingkat, ?int $id = null): bool {
    $sql = "SELECT id FROM kurikulum_mata_pelajaran
            WHERE kurikulum_id = :kurikulum_id
            AND mata_pelajaran_id = :mata_pelajaran_id
            AND tingkat = :tingkat";

    $params = [
      'kurikulum_id' => $kurikulumId,
      'mata_pelajaran_id' => $mapelId,
      'tingkat' => $tingkat
    ];

    if ($id !== null) {
      $sql .= " AND id != :id";
      $params['id'] = $id;
    }

    $sql .= " LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetch() !== false;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into kurikulum_mata_pelajaran (kurikulum_id, mata_pelajaran_id, tingkat, fase, jenis) values (:kurikulum_id, :mata_pelajaran_id, :tingkat, :fase, :jenis)");

    $stmt->execute([
      'kurikulum_id' => $data['kurikulum_id'],
      'mata_pelajaran_id' => $data['mapel_id'],
      'tingkat' => $data['tingkat'],
      'fase' => $data['fase'],
      'jenis' => $data['jenis'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select kmp.*, k.nama as nama_kurikulum, mp.nama as nama_mapel from kurikulum_mata_pelajaran  kmp join kurikulum k on k.id = kmp.kurikulum_id join mata_pelajaran mp on mp.id = kmp.mata_pelajaran_id limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from kurikulum_mata_pelajaran where kurikulum_id = 1");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function findById(int $id)
  {
    $stmt = $this->db->prepare("select * from kurikulum_mata_pelajaran where id = :id limit 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update kurikulum_mata_pelajaran set kurikulum_id = :kurikulum_id, mata_pelajaran_id = :mata_pelajaran_id, tingkat = :tingkat, fase = :fase, jenis = :jenis where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'kurikulum_id' => $data['kurikulum_id'],
      'mata_pelajaran_id' => $data['mapel_id'],
      'tingkat' => $data['tingkat'],
      'fase' => $data['fase'],
      'jenis' => $data['jenis'],
    ]);
  }

  public function toggle(int $id, int $status)
  {
    $stmt = $this->db->prepare("update kurikulum_mata_pelajaran set is_active = :status where id = :id");

    return $stmt->execute(['id' => $id, 'status' => $status]);
  }

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("
      SELECT
        kmp.id,
        mp.nama as nama_mapel,
        kmp.tingkat,
        kmp.fase
      FROM kurikulum_mata_pelajaran kmp
      JOIN mata_pelajaran mp
        ON kmp.mata_pelajaran_id = mp.id
      WHERE (
        CONCAT(mp.nama, ' - ', kmp.tingkat, ' - Fase ', kmp.fase) LIKE :keyword1
        OR mp.nama LIKE :keyword2
        OR kmp.tingkat LIKE :keyword3
        OR kmp.fase LIKE :keyword4
      )
      AND kmp.kurikulum_id = :kurikulum_id
      LIMIT 10
    ");

    $search = "%{$keyword}%";

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword4', $search, PDO::PARAM_STR);
    $stmt->bindValue(':kurikulum_id', 1, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;
    $search = "%{$keyword}%";

    $stmt = $this->db->prepare("
        SELECT
            kmp.*,
            k.nama AS nama_kurikulum,
            mp.nama AS nama_mapel
        FROM kurikulum_mata_pelajaran kmp
        JOIN kurikulum k ON k.id = kmp.kurikulum_id
        JOIN mata_pelajaran mp ON mp.id = kmp.mata_pelajaran_id
        WHERE (
            CONCAT(mp.nama, ' - ', kmp.tingkat, ' - Fase ', kmp.fase) LIKE :keyword1
            OR mp.nama LIKE :keyword2
            OR kmp.tingkat LIKE :keyword3
            OR kmp.fase LIKE :keyword4
        )
        AND kmp.kurikulum_id = 1
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword4', $search, PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countSearch(string $keyword)
  {
    $search = "%{$keyword}%";

    $stmt = $this->db->prepare("
        SELECT COUNT(*) AS total
        FROM kurikulum_mata_pelajaran kmp
        JOIN mata_pelajaran mp ON mp.id = kmp.mata_pelajaran_id
        WHERE (
            CONCAT(mp.nama, ' - ', kmp.tingkat, ' - Fase ', kmp.fase) LIKE :keyword1
            OR mp.nama LIKE :keyword2
            OR kmp.tingkat LIKE :keyword3
            OR kmp.fase LIKE :keyword4
        )
        AND kmp.kurikulum_id = 1
    ");

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword4', $search, PDO::PARAM_STR);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }
}