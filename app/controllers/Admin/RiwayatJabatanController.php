<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class RiwayatJabatanController extends Controller{
  #[Override]
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  public function index()
  {
    try {
      $page = max(1, (int) ($_GET['page'] ?? 1));
      $limit = 2;
      $keyword = trim($_GET['keyword'] ?? '');
      if ($keyword !== '') {
        $totalRows = $this->model('RiwayatJabatan')->countSearch($keyword);
      } else {
        $totalRows = $this->model('RiwayatJabatan')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $riwayatJabatan = $this->model('RiwayatJabatan')->search($keyword, $page, $limit);
      } else {
        $riwayatJabatan = $this->model('RiwayatJabatan')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'riwayatJabatan' => $riwayatJabatan,
          'pagination' => [
            'current_page' => $page,
            'total_rows' => $totalRows,
            'limit' => $limit,
            'total_pages' => $totalPages
          ],
        ]);
        exit;
      }
    } catch (Throwable $e) {
      error_log("GetAll Guru Mapel: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }

    $data['pegawai'] = $this->model('Pegawai')->getAllWithoutPagination();
    $data['jabatan'] = $this->model('Jabatan')->getAllWithoutPagination();
    $data['tahun_ajaran'] = $this->model('TahunAjaran')->getAllWithoutPagination();

    $this->dashboardView('admin/riwayat-jabatan/index', $data);
  }

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/riwayat-jabatan');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['pegawai_id'] = $_POST['pegawai_id'] ?? 0;
      $data['jabatan_id'] = $_POST['jabatan_id'] ?? 0;
      $data['tahun_id'] = $_POST['tahun_id'] ?? 0;

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'pegawai_id' => 'required|exists:pegawai,id',
        'jabatan_id' => 'required|exists:jabatan,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('RiwayatJabatan')->insert($data);

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di tambahkan.'
      ]);
      exit;
    } catch (Throwable $e) {
      if ($e->getCode() === '23000' && $e->errorInfo[1] === 1062) {
        echo json_encode([
          'success' => false,
          'message' => 'Data sudah ada.'
        ]);
        exit;
      }

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  public function show(int $id)
  {
    $riwayat_jabatan = $this->model('RiwayatJabatan')->getById($id);
    if (!$riwayat_jabatan) {
      echo json_encode([
        'success' => false,
        'message' => 'Data tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'riwayat_jabatan' => $riwayat_jabatan]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/riwayat-jabatan');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'];
      $data['pegawai_id'] = $_POST['pegawai_id'];
      $data['jabatan_id'] = $_POST['jabatan_id'];
      $data['tahun_id'] = $_POST['tahun_id'];

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'pegawai_id' => 'required|exists:pegawai,id',
        'jabatan_id' => 'required|exists:jabatan,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('RiwayatJabatan')->update($data);
      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di perbaharui.'
      ]);
      exit;
    } catch (Throwable $e) {
      if ($e->getCode() === '23000' && $e->errorInfo[1] === 1062) {
        echo json_encode([
          'success' => false,
          'message' => 'Data sudah ada.'
        ]);
        exit;
      }

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  public function suggestion()
  {
    $keyword = trim($_GET['keyword'] ?? '');
    $riwayat_jabatan = $this->model('RiwayatJabatan')->suggestion($keyword);

    echo json_encode(['riwayat_jabatan' => $riwayat_jabatan]);
    exit;
  }
}