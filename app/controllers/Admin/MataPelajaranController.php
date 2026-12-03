<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class MataPelajaranController extends Controller{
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
      $limit = 5;

      $keyword = trim($_GET['keyword'] ?? '');

      if ($keyword !== '') {
        $totalRows = $this->model('MataPelajaran')->countSearch($keyword);
      } else {
        $totalRows = $this->model('MataPelajaran')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $mapel = $this->model('MataPelajaran')->search($keyword, $page, $limit);
      } else {
        $mapel = $this->model('MataPelajaran')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'mapel' => $mapel,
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
      error_log("GetAll Mapel: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }

    $data['kelompok'] = $this->model('KelompokMapel')->getAll();

    $this->dashboardView('admin/mapel/index', $data);
  }

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/mata-pelajaran');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['nama'] = $_POST['nama'] ?? '';
      $data['kelompok_id'] = !empty($_POST['kelompok_id']) ? (int) $_POST['kelompok_id'] : null;
      $data['kode'] = $_POST['kode'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'nama' => 'required|unique:mata_pelajaran,nama',
        'kelompok_id' => 'nullable|exists:kelompok_mata_pelajaran,id',
        'kode' => 'required|unique:mata_pelajaran,kode',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('MataPelajaran')->insert($data);

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di tambahkan.'
      ]);
      exit;
    } catch (Throwable $e) {
      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  public function show(int $id)
  {
    $mapel = $this->model('MataPelajaran')->findById($id);
    if (!$mapel) {
      echo json_encode([
        'success' => false,
        'message' => 'Data Mata Pelajaran tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'mapel' => $mapel]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/mata-pelajaran');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'] ?? '';
      $data['nama'] = $_POST['nama'] ?? '';
      $data['kelompok_id'] = ($_POST['kelompok_id'] ?? '') === '' ? null : $_POST['kelompok_id'];
      $data['kode'] = $_POST['kode'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'nama' => 'required|unique:mata_pelajaran,nama,' . $data['id'],
        'kelompok_id' => 'nullable|exists:kelompok_mata_pelajaran,id',
        'kode' => 'required|unique:mata_pelajaran,kode,' . $data['id'],
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('MataPelajaran')->update($data);

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di perbaharui.'
      ]);
      exit;
    } catch (Throwable $e) {
      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  public function toggle()
  {
    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
      header('Location: ' . BASE_URL . '/admin/mata-pelajaran');
      exit;
    }

    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
      echo json_encode([
        'success' => false,
        'message' => 'CSRF Token tidak valid!'
      ]);
      exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? '';

    try {
      $mapelModel = $this->model('MataPelajaran');

      $mapel = $mapelModel->findById($id);
      if (!$mapel) {
        echo json_encode(['success' => false, 'message' => 'Data tidak di temukan.']);
        exit;
      }

      $newStatus = (int) $mapel['is_active'] === 1 ? 0 : 1;

      $this->pdo->beginTransaction();

      $mapelModel->toggle($id, $newStatus);

      $this->pdo->commit();

      $message = $newStatus === 1 ? 'Data berhasil di aktifkan.' : "Data berhasil di nonaktifkan.";

      echo json_encode(['success' => true, 'message' => $message]);
      exit;
    } catch (Throwable $e) {
      if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
      }

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  public function search()
  {
    $keyword = trim($_GET['keyword'] ?? '');
    $mapel = $this->model('MataPelajaran')->suggestion($keyword);

    echo json_encode(['mapel' => $mapel]);
    exit;
  }
}