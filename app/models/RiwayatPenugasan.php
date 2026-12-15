<?php

namespace App\Models;

use PDO;

class RiwayatPenugasan
{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function insert(array $data)
  {
    $stmt = $this->db->prepare("insert into riwayat_penugasan_pegawai (pegawai_id, jenis_penugasan_id, kelas_id, tahun_ajaran_id) values (:pegawai_id, :jenis_penugasan_id, :kelas_id, :tahun_ajaran_id)");

    return $stmt->execute([
      'pegawai_id' => $data['pegawai_id'],
      'jenis_penugasan_id' => $data['penugasan_id'],
      'kelas_id' => $data['kelas_id'],
      'tahun_ajaran_id' => $data['tahun_id'],
    ]);
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("select rpp.id, u.nama_lengkap as nama_pegawai, jp.nama as nama_penugasan, k.nama as nama_kelas, ta.nama as nama_tahun from riwayat_penugasan_pegawai rpp join pegawai p on rpp.pegawai_id = p.id join users u on p.user_id = u.id join jenis_penugasan jp on rpp.jenis_penugasan_id = jp.id left join kelas k on rpp.kelas_id = k.id join tahun_ajaran ta on rpp.tahun_ajaran_id = ta.id order by rpp.id limit :limit offset :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from riwayat_penugasan_pegawai");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function getById(int $id)
  {
    $sql = "select * from riwayat_penugasan_pegawai where id = :id limit 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $stmt = $this->db->prepare("update riwayat_penugasan_pegawai set pegawai_id = :pegawai_id, jenis_penugasan_id = :jenis_penugasan_id, kelas_id = :kelas_id, tahun_ajaran_id = :tahun_ajaran_id where id = :id");
    $stmt->execute([
      'id' => $data['id'],
      'pegawai_id' => $data['pegawai_id'],
      'jenis_penugasan_id' => $data['penugasan_id'],
      'kelas_id' => $data['kelas_id'],
      'tahun_ajaran_id' => $data['tahun_id'],
    ]);
  }

  public function cekUniqueWaliPegawai(int $pegawaiId, int $tahunId, ?int $id = null): bool
  {
    $sql = "select id from riwayat_penugasan_pegawai where pegawai_id = :pegawai_id and jenis_penugasan_id = 1 and tahun_ajaran_id = :tahun_id";

    $params = [
      'pegawai_id' => $pegawaiId,
      'tahun_id' => $tahunId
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

  public function cekUniqueWaliKelas(int $kelasId, int $tahunId, ?int $id = null): bool
  {
    $sql = "select id from riwayat_penugasan_pegawai where kelas_id = :kelas_id and jenis_penugasan_id = 1 and tahun_ajaran_id = :tahun_id";

    $params = [
      'kelas_id' => $kelasId,
      'tahun_id' => $tahunId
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

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $sql = "SELECT
                rpp.id,
                u.nama_lengkap AS nama_pegawai,
                jp.nama as nama_penugasan,
                k.nama as nama_kelas,
                ta.nama AS nama_tahun
            FROM riwayat_penugasan_pegawai rpp
            JOIN pegawai p
                ON rpp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jenis_penugasan jp
                ON rpp.jenis_penugasan_id = jp.id
            left join kelas k
                on rpp.kelas_id = k.id
            JOIN tahun_ajaran ta
                ON rpp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                jp.nama, ' - ',
                COALESCE(k.nama, '-'), ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rpp.id DESC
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
            FROM riwayat_penugasan_pegawai rpp
            JOIN pegawai p
                ON rpp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jenis_penugasan jp
                ON rpp.jenis_penugasan_id = jp.id
            left join kelas k
                on rpp.kelas_id = k.id
            JOIN tahun_ajaran ta
                ON rpp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                jp.nama, ' - ',
                COALESCE(k.nama, '-'), ' - ',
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
                rpp.id,
                CONCAT(
                    u.nama_lengkap, ' - ',
                    jp.nama, ' - ',
                    COALESCE(k.nama, ' - '), ' - ',
                    ta.nama
                ) AS nama
            FROM riwayat_penugasan_pegawai rpp
            JOIN pegawai p
                ON rpp.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN jenis_penugasan jp
                ON rpp.jenis_penugasan_id = jp.id
            left join kelas k
                on rpp.kelas_id = k.id
            JOIN tahun_ajaran ta
                ON rpp.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                jp.nama, ' - ',
                COALESCE(k.nama, ' - '), ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rpp.id DESC
            LIMIT 10";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
