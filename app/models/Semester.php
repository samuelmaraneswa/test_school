<?php
namespace App\Models;

use PDO;

class Semester{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function cekUniqueSemester(int $tahunAjaranId, string $nama, ?int $id = null): bool
  {
    $sql = "select id from semester where tahun_ajaran_id = :tahun_ajaran_id and nama = :nama";

    $params = [
      'tahun_ajaran_id' => $tahunAjaranId,
      'nama' => $nama
    ];

    if($id !== null){
      $sql .= " and id != :id";
      $params['id'] = $id;
    }

    $sql .= " limit 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetch() !== false;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into semester (tahun_ajaran_id, nama, tanggal_mulai, tanggal_selesai) values (:tahun_ajaran_id, :nama, :tanggal_mulai, :tanggal_selesai)");

    $stmt->execute([
      'tahun_ajaran_id' => $data['tahun_ajaran_id'],
      'nama' => $data['nama'],
      'tanggal_mulai' => $data['tanggal_mulai'],
      'tanggal_selesai' => $data['tanggal_selesai'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getAllWithoutPagination()
  {

    $stmt = $this->db->prepare("select * from semester");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  
  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select semester .*, tahun_ajaran.nama as tahun_ajaran from semester join tahun_ajaran on semester.tahun_ajaran_id = tahun_ajaran.id limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function findById(int $id)
  {
    $stmt = $this->db->prepare("select * from semester where id = :id limit 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update semester set tahun_ajaran_id = :tahun_ajaran_id, nama = :nama, tanggal_mulai = :tanggal_mulai, tanggal_selesai = :tanggal_selesai where id = :id");

    return $stmt->execute([
      'id' => $data['id'],
      'tahun_ajaran_id' => $data['tahun_ajaran_id'],
      'nama' => $data['nama'],
      'tanggal_mulai' => $data['tanggal_mulai'],
      'tanggal_selesai' => $data['tanggal_selesai'],
    ]);
  }

  public function toggle(int $id, int $status)
  {
    if($status === 1){
      $stmt = $this->db->prepare("update semester set is_active = 0");
      $stmt->execute();
    }

    $stmt = $this->db->prepare("update semester set is_active = :status where id = :id");

    return $stmt->execute(['id' => $id, 'status' => $status]);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from semester");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function countSearch(string $keyword)
  {
    $stmt = $this->db->prepare("
      select count(*) as total 
      from semester 
      join tahun_ajaran 
        on semester.tahun_ajaran_id = tahun_ajaran.id 
      where concat(semester.nama, ' - ', tahun_ajaran.nama) like :keyword1
        or semester.nama like :keyword2
        or tahun_ajaran.nama like :keyword3
    ");

    $search = "%{$keyword}%";

    $stmt->bindValue(':keyword1', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword2', $search, PDO::PARAM_STR);
    $stmt->bindValue(':keyword3', $search, PDO::PARAM_STR);
    $stmt->execute();

    return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("
      select 
        semester .*, 
        tahun_ajaran.nama as tahun_ajaran 
      from semester 
      join tahun_ajaran 
        on semester.tahun_ajaran_id = tahun_ajaran.id 
      where concat(semester.nama, ' - ', tahun_ajaran.nama) like :keyword1
        or semester.nama like :keyword2
        or tahun_ajaran.nama like :keyword3 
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

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("
      select 
        semester.id, 
        semester.nama, 
        tahun_ajaran.nama as tahun_ajaran 
      from semester 
      join tahun_ajaran 
        on semester.tahun_ajaran_id = tahun_ajaran.id 
      where concat(semester.nama, ' - ', tahun_ajaran.nama) like :keyword1 
        or semester.nama like :keyword2 
        or tahun_ajaran.nama like :keyword3 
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

  public function deactiveAll()
  {
    $stmt = $this->db->prepare("update semester set is_active = 0");
    return $stmt->execute();
  }

  public function deactiveByTahunAjaran(int $id)
  {
    $stmt = $this->db->prepare("update semester set is_active = 0 where tahun_ajaran_id = :id");
    return $stmt->execute(['id' => $id]);
  }

  public function getNameWithTahun()
  {
    $stmt = $this->db->prepare("select s.id, s.nama, s.tahun_ajaran_id, ta.nama as tahun_ajaran from semester s join tahun_ajaran ta on s.tahun_ajaran_id = ta.id order by s.tahun_ajaran_id desc, s.nama asc");

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function cekSemesterTahunAjaran(int $semester_id, int $tahun_id) 
  {
    $stmt = $this->db->prepare("select count(*) from semester where id = :semester_id and tahun_ajaran_id = :tahun_id");

    $stmt->execute([
      ':semester_id' => $semester_id,
      ':tahun_id' => $tahun_id
    ]);

    return $stmt->fetchColumn() > 0;
  }
}