<?php

namespace App\Models;

use PDO;

class GuruMapel{
  private PDO $db;

  public function __construct(PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function insert(array $data)
  {
    $sql = "insert into riwayat_guru_mapel (pegawai_id, kurikulum_mata_pelajaran_id, kelas_id, tahun_ajaran_id) values (:pegawai_id, :kurikulum_mata_pelajaran_id, :kelas_id, :tahun_ajaran_id)";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':pegawai_id', $data['pegawai_id'], PDO::PARAM_INT);
    $stmt->bindValue(':kurikulum_mata_pelajaran_id', $data['kurikulum_mata_pelajaran_id'], PDO::PARAM_INT);
    $stmt->bindValue(':kelas_id', $data['kelas_id'], PDO::PARAM_INT);
    $stmt->bindValue(':tahun_ajaran_id', $data['tahun_id'], PDO::PARAM_INT);
    // echo json_encode([
    //   'debug' => true,
    //   'kurikulum_mata_pelajaran_id' => $data['kurikulum_mata_pelajaran_id'],
    //   'type' => gettype($data['kurikulum_mata_pelajaran_id'])
    // ]);
    // exit;
    $stmt->execute();

    return $this->db->lastInsertId();
  }

  public function getAll(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $stmt = $this->db->prepare("
      select 
        rgm.id,
        u.nama_lengkap as nama_pegawai,
        mp.nama as nama_mapel,
        k.nama as nama_kurikulum,
        kmp.tingkat,
        kl.nama as nama_kelas,
        ta.nama as nama_tahun
      from riwayat_guru_mapel rgm
      join pegawai p
        on rgm.pegawai_id = p.id
      join users u
        on p.user_id = u.id
      join kurikulum_mata_pelajaran kmp
        on rgm.kurikulum_mata_pelajaran_id = kmp.id
      join mata_pelajaran mp
        on kmp.mata_pelajaran_id = mp.id
      join kurikulum k
        on kmp.kurikulum_id = k.id
      join kelas kl
        on rgm.kelas_id = kl.id
      join tahun_ajaran ta
        on rgm.tahun_ajaran_id = ta.id
      order by rgm.id desc
      limit :limit offset :offset
    ");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countAll()
  {
    $stmt = $this->db->prepare("select count(*) as total from riwayat_guru_mapel");
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function cekUniqueGuruMapel(int $pegawaiId, int $kurikulumMapelId, int $kelasId, int $tahunId, ?int $id = null) 
  {
    $sql = "SELECT COUNT(*)
            FROM riwayat_guru_mapel
            WHERE pegawai_id = :pegawai_id
            AND kurikulum_mata_pelajaran_id = :kurikulum_mapel_id
            AND kelas_id = :kelas_id
            AND tahun_ajaran_id = :tahun_id";

    if($id !== null){
      $sql .= " AND id != :id";
    }

    $sql .= " limit 1";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':pegawai_id', $pegawaiId, PDO::PARAM_INT);
    $stmt->bindValue(':kurikulum_mapel_id', $kurikulumMapelId, PDO::PARAM_INT);
    $stmt->bindValue(':kelas_id', $kelasId, PDO::PARAM_INT);
    $stmt->bindValue(':tahun_id', $tahunId, PDO::PARAM_INT);

    if($id !== null){
      $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    }

    $stmt->execute();

    return $stmt->fetchColumn() > 0;
  }
 
  public function getById(int $id)
  {
    $sql = "select rgm.id, rgm.pegawai_id, kmp.kurikulum_id, kmp.mata_pelajaran_id, kmp.tingkat, rgm.kelas_id, rgm.tahun_ajaran_id from riwayat_guru_mapel rgm join kurikulum_mata_pelajaran kmp on rgm.kurikulum_mata_pelajaran_id = kmp.id where rgm.id = :id limit 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $sql = "update riwayat_guru_mapel set pegawai_id = :pegawai_id, kurikulum_mata_pelajaran_id = :kurikulum_mata_pelajaran_id, kelas_id = :kelas_id, tahun_ajaran_id = :tahun_ajaran_id where id = :id";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':pegawai_id', $data['pegawai_id'], PDO::PARAM_INT);
    $stmt->bindValue(':kurikulum_mata_pelajaran_id', $data['kurikulum_mata_pelajaran_id'], PDO::PARAM_INT);
    $stmt->bindValue(':kelas_id', $data['kelas_id'], PDO::PARAM_INT);
    $stmt->bindValue(':tahun_ajaran_id', $data['tahun_id'], PDO::PARAM_INT);
    $stmt->bindValue(':id', $data['id'], PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->rowCount();
  }

  public function suggestion(string $keyword)
  {
    $sql = "SELECT
                rgm.id,
                CONCAT(
                    u.nama_lengkap, ' - ',
                    k.nama, ' - ',
                    kmp.tingkat, ' - ',
                    mp.nama, ' - ',
                    kl.nama, ' - ',
                    ta.nama
                ) AS nama
            FROM riwayat_guru_mapel rgm
            JOIN pegawai p
                ON rgm.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN kurikulum_mata_pelajaran kmp
                ON rgm.kurikulum_mata_pelajaran_id = kmp.id
            JOIN kurikulum k
                ON kmp.kurikulum_id = k.id
            JOIN mata_pelajaran mp
                ON kmp.mata_pelajaran_id = mp.id
            JOIN kelas kl
                ON rgm.kelas_id = kl.id
            JOIN tahun_ajaran ta
                ON rgm.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                k.nama, ' - ',
                kmp.tingkat, ' - ',
                mp.nama, ' - ',
                kl.nama, ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rgm.id DESC
            LIMIT 10";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function countSearch(string $keyword)
  {
    $sql = "SELECT COUNT(*)
            FROM riwayat_guru_mapel rgm
            JOIN pegawai p
                ON rgm.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN kurikulum_mata_pelajaran kmp
                ON rgm.kurikulum_mata_pelajaran_id = kmp.id
            JOIN kurikulum k
                ON kmp.kurikulum_id = k.id
            JOIN mata_pelajaran mp
                ON kmp.mata_pelajaran_id = mp.id
            JOIN kelas kl
                ON rgm.kelas_id = kl.id
            JOIN tahun_ajaran ta
                ON rgm.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                k.nama, ' - ',
                kmp.tingkat, ' - ',
                mp.nama, ' - ',
                kl.nama, ' - ',
                ta.nama
            ) LIKE :keyword";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->execute();

    return (int) $stmt->fetchColumn();
  }

  public function search(string $keyword, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;

    $sql = "SELECT
                rgm.id,
                u.nama_lengkap AS nama_pegawai,
                k.nama AS nama_kurikulum,
                kmp.tingkat,
                mp.nama AS nama_mapel,
                kl.nama AS nama_kelas,
                ta.nama AS nama_tahun
            FROM riwayat_guru_mapel rgm
            JOIN pegawai p
                ON rgm.pegawai_id = p.id
            JOIN users u
                ON p.user_id = u.id
            JOIN kurikulum_mata_pelajaran kmp
                ON rgm.kurikulum_mata_pelajaran_id = kmp.id
            JOIN kurikulum k
                ON kmp.kurikulum_id = k.id
            JOIN mata_pelajaran mp
                ON kmp.mata_pelajaran_id = mp.id
            JOIN kelas kl
                ON rgm.kelas_id = kl.id
            JOIN tahun_ajaran ta
                ON rgm.tahun_ajaran_id = ta.id
            WHERE CONCAT(
                u.nama_lengkap, ' - ',
                k.nama, ' - ',
                kmp.tingkat, ' - ',
                mp.nama, ' - ',
                kl.nama, ' - ',
                ta.nama
            ) LIKE :keyword
            ORDER BY rgm.id DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':keyword', "%{$keyword}%");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getRiwayatGuruMapelId(int $pegawai_id, int $mapel_id, int $kelas_id, int $tahun_id)
  {
    $stmt = $this->db->prepare("select rgm.id from riwayat_guru_mapel rgm join kurikulum_mata_pelajaran kmp on rgm.kurikulum_mata_pelajaran_id = kmp.id where rgm.pegawai_id = :pegawai_id and kmp.mata_pelajaran_id = :mapel_id and rgm.kelas_id = :kelas_id and rgm.tahun_ajaran_id = :tahun_id limit 1");

    $stmt->execute([
      ':pegawai_id' => $pegawai_id,
      ':mapel_id' => $mapel_id,
      ':kelas_id' => $kelas_id,
      ':tahun_id' => $tahun_id
    ]);

    return $stmt->fetchColumn() ?: null;
  }
}