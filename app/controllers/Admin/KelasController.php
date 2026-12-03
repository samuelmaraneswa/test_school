<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Throwable;

class KelasController extends Controller{
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  public function index()
  {
    try{
      $page = max(1, (int) ($_GET['page'] ?? 1));
      $limit = 2;

      $keyword = trim($_GET['keyword'] ?? '');
      if ($keyword !== '') {
        $totalRows = $this->model('Kelas')->countSearch($keyword);
      } else {
        $totalRows = $this->model('Kelas')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $kelas = $this->model('Kelas')->search($keyword, $page, $limit);
      } else {
        $kelas = $this->model('Kelas')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'kelas' => $kelas,
          'pagination' => [
            'current_page' => $page,
            'total_rows' => $totalRows,
            'limit' => $limit,
            'total_pages' => $totalPages
          ],
        ]);
        exit;
      } 
    }catch(Throwable $e){
      error_log("GetAll Kelas: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
    $this->dashboardView('admin/kelas/index');
  } 

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/kelas');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['nama'] = $_POST['nama'] ?? '';
      $data['tingkat'] = $_POST['tingkat'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'nama' => 'required|unique:kelas,nama',
        'tingkat' => 'required|in:X,XI,XII',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('Kelas')->insert($data);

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
    $kelas = $this->model('Kelas')->findById($id);
    if (!$kelas) {
      echo json_encode([
        'success' => false,
        'message' => 'Data Kelas tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'kelas' => $kelas]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/kelas');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'] ?? '';
      $data['nama'] = $_POST['nama'] ?? '';
      $data['tingkat'] = $_POST['tingkat'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'nama' => 'required|unique:kelas,nama,' . $data['id'],
        'tingkat' => 'required|in:X,XI,XII',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('Kelas')->update($data);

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

  public function destroy()
  {
    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
      header('Location: ' . BASE_URL . '/admin/kelas');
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
    $id = $input['id'] ?? 0;

    try{
      $kelasModel = $this->model('Kelas');

      $kelas = $kelasModel->findById($id);
      if(!$kelas){
        echo json_encode([
          'success' => false,
          'message' => 'Data kelas tidak ditemukan.'
        ]);
        exit;
      }

      $kelasModel->delete($id);

      echo json_encode([
        'success' => true,
        'message' => 'Data kelas berhasil dihapus.'
      ]);
      exit;
    }catch(Throwable $e){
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
    $kelas = $this->model('Kelas')->suggestion($keyword);

    echo json_encode(['kelas' => $kelas]);
    exit;
  }
}