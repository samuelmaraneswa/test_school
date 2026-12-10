<?php
namespace App\Models;

use PDO;

class Kelas{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into kelas (nama, tingkat) values (:nama, :tingkat)");
    $stmt->execute([
      'nama' => $data['nama'],
      'tingkat' => $data['tingkat'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select * from kelas ORDER BY FIELD(tingkat, 'X', 'XI', 'XII') ASC, nama ASC limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  
  public function getAllWithoutPagination()
  {
    $stmt = $this->db->prepare("select * from kelas");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from kelas");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function findById(int $id)
  {
    $stmt = $this->db->prepare("select * from kelas where id = :id limit 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update kelas set nama = :nama, tingkat = :tingkat where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'nama' => $data['nama'],
      'tingkat' => $data['tingkat'],
    ]);
  }

  public function delete(int $id)
  {
    $stmt = $this->db->prepare("delete from kelas where id = :id");
    return $stmt->execute(['id' => $id]);
  }

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("select * from kelas where nama like :keyword limit 10");
    $stmt->execute(['keyword' => '%' . $keyword . '%']);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countSearch(string $keyword)
  {
    $stmt = $this->db->prepare("select count(*) as total from kelas where nama like :keyword");

    $stmt->execute(['keyword' => '%' . $keyword . '%']);

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select * from kelas where nama like :keyword limit :limit offset :offset");

    $stmt->bindValue(':keyword', '%' . $keyword . '%');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}