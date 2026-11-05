<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Pegawai
{
  private PDO $db;

  public function __construct()
  {
    $database = new Database;
    $this->db = $database->connect();
  }

  public function findByUserId(int $id)
  {
    $sql = "select * from pegawai where user_id = :user_id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'user_id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function findUserIdById(int $id)
  {
    $sql = "SELECT user_id FROM pegawai WHERE user_id = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function generateKodePegawai(string $prefix)
  {
    $sql = "SELECT kode_pegawai
            FROM pegawai
            ORDER BY CAST(RIGHT(kode_pegawai, 3) AS UNSIGNED) DESC
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pegawai) {
      return $prefix . '001';
    }

    $lastNumber = (int) substr($pegawai['kode_pegawai'], -3);

    return $prefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
  }

  public function insert(array $data)
  {
    $sql = "insert into pegawai (user_id, kode_pegawai, jabatan) values (:user_id, :kode_pegawai, :jabatan)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'user_id' => $data['user_id'],
      'kode_pegawai' => $data['kode_pegawai'],
      'jabatan' => $data['jabatan'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $sql = "SELECT u.id, u.nama_lengkap, u.login_id
        FROM pegawai p
        JOIN users u ON p.user_id = u.id
        WHERE u.is_active = 1
        LIMIT :limit OFFSET :offset";
    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getDetail(int $id)
  {
    $sql = "select p.*, u.id, u.nama_lengkap, u.login_id, u.nik, u.jenis_kelamin, u.tempat_lahir, u.tanggal_lahir, u.alamat, u.no_hp, u.email, u.role, u.tipe_akun, u.avatar from pegawai p JOIN users u on p.user_id = u.id where u.id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'id' => $id,
    ]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $sql = "update pegawai set kode_pegawai = :kode_pegawai, jabatan = :jabatan where user_id = :user_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'user_id' => $data['id'],
      'kode_pegawai' => $data['kode_pegawai'],
      'jabatan' => $data['jabatan'],
    ]);
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $sql = "SELECT u.id, u.nama_lengkap, u.login_id
        FROM pegawai p
        JOIN users u ON p.user_id = u.id
        WHERE u.is_active = 1
        AND u.nama_lengkap LIKE :keyword
        LIMIT :limit OFFSET :offset";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':keyword', '%' . $keyword . '%');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $sql = "SELECT COUNT(*) AS total
            FROM pegawai p
            JOIN users u ON p.user_id = u.id
            WHERE u.is_active = 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function countSearch(string $keyword)
  {
    $sql = "SELECT COUNT(*) AS total
            FROM pegawai p
            JOIN users u ON p.user_id = u.id
            WHERE u.is_active = 1
            AND u.nama_lengkap LIKE :keyword";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'keyword' => '%' . $keyword . '%'
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function delete(int $id)
  {
    $stmt = $this->db->prepare("update users set is_active = 0 where id = :id");
    return $stmt->execute(['id' => $id]);
  }
}
