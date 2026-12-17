<?php

namespace App\Models;

use PDO;

class MataPelajaran{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into mata_pelajaran (nama, kelompok_id, kode) values (:nama, :kelompok_id, :kode)");
    $stmt->execute([
      'nama' => $data['nama'],
      'kelompok_id' => $data['kelompok_id'],
      'kode' => $data['kode'],
    ]);

    return $this->db->lastInsertId();
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from mata_pelajaran");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select * from mata_pelajaran limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getAllWithoutPagination()
  {
    $stmt = $this->db->prepare("select * from mata_pelajaran where is_active = 1");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("
    select * 
    from mata_pelajaran 
    where concat(nama, ' - ', kode) like :keyword1
      or nama like :keyword2
      or kode like :keyword3
    limit :limit offset :offset");

    $search = "%{$keyword}%";

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countSearch(string $keyword)
  {
    $stmt = $this->db->prepare("
      select count(*) as total 
      from mata_pelajaran 
      where concat (nama, ' - ', kode) like :keyword1
        or nama like :keyword2
        or kode like :keyword3
    ");

    $search = "%{$keyword}%";

    $stmt->execute([
      'keyword1' => $search,
      'keyword2' => $search,
      'keyword3' => $search
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function findById(int $id)
  {
    $stmt = $this->db->prepare("select * from mata_pelajaran where id = :id limit 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update mata_pelajaran set nama = :nama, kelompok_id = :kelompok_id, kode = :kode where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'nama' => $data['nama'],
      'kelompok_id' => $data['kelompok_id'],
      'kode' => $data['kode'],
    ]);
  }

  public function toggle(int $id, int $status)
  {
    $stmt = $this->db->prepare("update mata_pelajaran set is_active = :status where id = :id");

    return $stmt->execute(['id' => $id, 'status' => $status]);
  }

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("
      select 
        id, nama, kode 
      from mata_pelajaran where concat(nama, ' - ', kode) like :keyword1
        or nama like :keyword2 
        or kode like :keyword3
      limit 10");

    // $stmt->execute([
    //   'keyword' => '%' . $keyword .'%',
    // ]);

    $search = "%{$keyword}%";

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function suggestionForJadwalPelajaran(string $keyword)
  {
    $stmt = $this->db->prepare("select * from mata_pelajaran where nama like :keyword limit 10");
    $stmt->execute(['keyword' => '%' . $keyword . '%']);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}