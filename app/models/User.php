<?php

namespace App\Models;

use PDO;
use App\Core\Database;

class User {
  private PDO $db;

  public function __construct() {
    $database = new Database;
    $this->db = $database->connect();
  }

  public function findByUsername(string $username){
    $sql = "select * from users where login_id = :username LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'username' => $username,
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  } 

  public function findById(int $id){
    $sql = "select * from users where id = :id limit 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function insert(array $data)
  {
    $sql = "insert into users (login_id, nama_lengkap, nik, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, email, password, role, tipe_akun, avatar) values (:login_id, :nama_lengkap, :nik, :jenis_kelamin, :tempat_lahir, :tanggal_lahir, :alamat, :no_hp, :email, :password, :role, :tipe_akun, :avatar)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'login_id' => $data['login_id'],
      'nama_lengkap' => $data['nama_lengkap'],
      'nik' => $data['nik'],
      'jenis_kelamin' => $data['jenis_kelamin'],
      'tempat_lahir' => $data['tempat_lahir'],
      'tanggal_lahir' => $data['tanggal_lahir'],
      'alamat' => $data['alamat'],
      'no_hp' => $data['no_hp'],
      'email' => $data['email'],
      'password' => hashPassword($data['kode_pegawai']),
      'role' => $data['role'],
      'tipe_akun' => $data['tipe_akun'],
      'avatar' => $data['avatar'],
    ]);

    return $this->db->lastInsertId();
  }

  public function getTotalUsers()
  {
    $sql = "select count(*) as total from users";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
  }

  public function getDetail(int $id)
  {
    $sql = "SELECT * FROM users WHERE id = ?";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch(\PDO::FETCH_ASSOC);
  }

  public function update(array $data)
  {
    $sql = "update users set login_id = :login_id, nama_lengkap = :nama_lengkap, nik = :nik, jenis_kelamin = :jenis_kelamin, tempat_lahir = :tempat_lahir, tanggal_lahir = :tanggal_lahir, alamat = :alamat, no_hp = :no_hp, email = :email, role = :role, tipe_akun = :tipe_akun, avatar = :avatar where id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'id' => $data['id'],
      'login_id' => $data['login_id'],
      'nama_lengkap' => $data['nama_lengkap'],
      'nik' => $data['nik'],
      'jenis_kelamin' => $data['jenis_kelamin'],
      'tempat_lahir' => $data['tempat_lahir'],
      'tanggal_lahir' => $data['tanggal_lahir'],
      'alamat' => $data['alamat'],
      'no_hp' => $data['no_hp'],
      'email' => $data['email'],
      'role' => $data['role'],
      'tipe_akun' => $data['tipe_akun'],
      'avatar' => $data['avatar'],
    ]);
  }

  // public function findByEmail(string $email, int $id)
  // {
  //   $stmt = $this->db->prepare("
  //       SELECT id
  //       FROM users
  //       WHERE email = :email
  //       AND id != :id
  //       LIMIT 1
  //   ");

  //   $stmt->execute([
  //     'email' => $email,
  //     'id' => $id
  //   ]);

  //   return $stmt->fetch(PDO::FETCH_ASSOC);
  // }

  public function findUserIdById($id)
  {
    $sql = "select * from users where id = :id limit 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function findByEmail(string $email, ?int $id = null)
  {
    $sql = "
        SELECT id
        FROM users
        WHERE email = :email
    ";

    $params = ['email' => $email];

    if ($id !== null) {
      $sql .= " AND id != :id";
      $params['id'] = $id;
    }

    $sql .= " LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // public function findByNik(string $nik, int $id)
  // {
  //   $stmt = $this->db->prepare("
  //       SELECT id
  //       FROM users
  //       WHERE nik = :nik
  //       AND id != :id
  //       LIMIT 1
  //   ");

  //   $stmt->execute([
  //     'nik' => $nik,
  //     'id' => $id
  //   ]);

  //   return $stmt->fetch(PDO::FETCH_ASSOC);
  // }

  public function findByNik(string $nik, ?int $id = null)
  {
    $sql = "
        SELECT id
        FROM users
        WHERE nik = :nik
    ";

    $params = [
      'nik' => $nik
    ];

    if ($id !== null) {
      $sql .= " AND id != :id";
      $params['id'] = $id;
    }

    $sql .= " LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function delete(int $id)
  {
    $stmt = $this->db->prepare("
        UPDATE users
        SET is_active = 0
        WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);
  }

  public function suggestion(string $keyword)
  {
    $stmt = $this->db->prepare("select id, nama_lengkap from users where nama_lengkap like :keyword limit 10");
    $stmt->execute(['keyword' => '%' . $keyword . "%"]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function updatePass(string $password, int $id)
  {
    $sql = "update users set password = :password, must_change_password = 0 where id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      'password' => password_hash($password, PASSWORD_DEFAULT),
      'id' => $id
    ]);
  }
}