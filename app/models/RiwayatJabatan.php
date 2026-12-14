<?php

namespace App\Models;

use PDO;

class RiwayatJabatan{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into riwayat_jabatan_pegawai (pegawai_id, jabatan_id, tahun_ajaran_id) values (:pegawai_id, :jabatan_id, :tahun_ajaran_id)");

    $stmt->execute([
      'pegawai_id' => $data['pegawai_id'],
      'jabatan_id' => $data['jabatan_id'],
      'tahun_ajaran_id' => $data['tahun_id'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select rjp.id, u.nama_lengkap as nama_pegawai, j.nama as nama_jabatan, ta.nama as nama_tahun from riwayat_jabatan_pegawai rjp join pegawai p on rjp.pegawai_id = p.id join users u on p.user_id = u.id join jabatan j on rjp.jabatan_id = j.id join tahun_ajaran ta on rjp.tahun_ajaran_id = ta.id order by rjp.id limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from riwayat_jabatan_pegawai");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function getById(int $id)
  {
    $sql = "select * from riwayat_jabatan_pegawai where id = :id limit 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update riwayat_jabatan_pegawai set pegawai_id = :pegawai_id, jabatan_id = :jabatan_id, tahun_ajaran_id = :tahun_ajaran_id where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'pegawai_id' => $data['pegawai_id'],
      'jabatan_id' => $data['jabatan_id'],
      'tahun_ajaran_id' => $data['tahun_id'],
    ]);
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $sql = "SELECT
                rjp.id,
                u.nama_lengkap AS nama_pegawai,
                j.nama as nama_jabatan,
                ta.nama AS nama_tahun
            FROM riwayat_jabatan_pegawai rjp
            JOIN pegawai p
                ON rjp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jabatan j
                ON rjp.jabatan_id = j.id
            JOIN tahun_ajaran ta
                ON rjp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                j.nama, ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rjp.id DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countSearch(string $keyword)
  {
    $sql = "SELECT COUNT(*)
            FROM riwayat_jabatan_pegawai rjp
            JOIN pegawai p
                ON rjp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jabatan j
                ON rjp.jabatan_id = j.id
            JOIN tahun_ajaran ta
                ON rjp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                j.nama, ' - ',
                ta.nama
            ) LIKE :keyword";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->execute();

    return (int) $stmt->fetchColumn();
  }

  public function suggestion(string $keyword)
  {
    $sql = "SELECT
                rjp.id,
                CONCAT(
                    u.nama_lengkap, ' - ',
                    j.nama, ' - ',
                    ta.nama
                ) AS nama
            FROM riwayat_jabatan_pegawai rjp
            JOIN pegawai p
                ON rjp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jabatan j
                ON rjp.jabatan_id = j.id
            JOIN tahun_ajaran ta
                ON rjp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                j.nama, ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rjp.id DESC
            LIMIT 10";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}