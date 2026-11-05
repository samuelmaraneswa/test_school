<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
  private $host = "localhost";
  private $dbname = "test_sekolah";
  private $username = "root";
  private $password = "";

  public PDO $conn;

  public function connect()
  {
    $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);

    $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $this->conn;
  }
}
