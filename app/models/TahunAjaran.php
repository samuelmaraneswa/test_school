<?php
namespace App\Models;

use PDO;

class TahunAjaran{ 
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select * from tahun_ajaran limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  
  public function getAllWithoutPagination()
  {
    $stmt = $this->db->prepare("select * from tahun_ajaran");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  
  public function getAllForSelect()
  {
    $stmt = $this->db->prepare("select * from tahun_ajaran order by tanggal_mulai desc");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from tahun_ajaran");
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function countSearch(string $keyword)
  {
    $stmt = $this->db->prepare("select count(*) as total from tahun_ajaran where nama like :keyword");

    $stmt->execute(['keyword' => '%' . $keyword . '%']);

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function findById(int $id){
    $stmt = $this->db->prepare("select * from tahun_ajaran where id = :id limit 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into tahun_ajaran (nama, tanggal_mulai, tanggal_selesai) values (:nama, :tanggal_mulai, :tanggal_selesai)");
    $stmt->execute([
      'nama' => $data['nama'],
      'tanggal_mulai' => $data['tanggal_mulai'],
      'tanggal_selesai' => $data['tanggal_selesai'],
    ]);

    return $this->db->lastInsertId();
  }

  public function update(array $data){
    $stmt = $this->db->prepare("update tahun_ajaran set nama = :nama, tanggal_mulai = :tanggal_mulai, tanggal_selesai = :tanggal_selesai where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'nama' => $data['nama'],
      'tanggal_mulai' => $data['tanggal_mulai'],
      'tanggal_selesai' => $data['tanggal_selesai'],
    ]);
  }

  public function toggle(int $id, int $status)
  {
    if($status === 1){
      $stmt = $this->db->prepare("update tahun_ajaran set is_active = 0");
      $stmt->execute();
    }

    $stmt = $this->db->prepare("update tahun_ajaran set is_active = :status where id = :id");

    return $stmt->execute(['id' => $id, 'status' => $status]);
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select * from tahun_ajaran where nama like :keyword limit :limit offset :offset");

    $stmt->bindValue(':keyword', '%' . $keyword . '%');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("select * from tahun_ajaran where nama like :keyword limit 10");
    $stmt->execute(['keyword' => '%' . $keyword . '%']);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}