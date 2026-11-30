<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use Override;
use PDO;
use Throwable;

class TahunAjaranController extends Controller{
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
      
      if($keyword !== ''){
        $totalRows = $this->model('TahunAjaran')->countSearch($keyword);
      }else{
        $totalRows = $this->model('TahunAjaran')->countAll();
      }
      
      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $tahun_ajaran = $this->model('TahunAjaran')->search($keyword, $page, $limit);
      }else{
        $tahun_ajaran = $this->model('TahunAjaran')->getAll($page, $limit);
      }
      
      if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
        // echo json_encode(['keyword' => $keyword]);exit;
        echo json_encode([
          // 'keyword' => $keyword,
          'tahun_ajaran' => $tahun_ajaran,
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
      error_log("GetAll TahunAjaran: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
    $this->dashboardView('admin/tahun_ajaran/index');
  }

  public function tambah()
  {
    $this->dashboardView('admin/tahun_ajaran/tambah');
  }

  public function store()
  {
    try{
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/tahun-ajaran');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['nama'] = $_POST['nama'] ?? '';
      $data['tanggal_mulai'] = $_POST['tanggal_mulai'] ?? '';
      $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'nama' => 'required|unique:tahun_ajaran,nama',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after:tanggal_mulai',
      ]);

      if($validator->fails()){
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('TahunAjaran')->insert($data);

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di tambahkan.'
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

  public function show(int $id)
  {
    $tahunAjaran = $this->model('TahunAjaran')->findById($id);
    if (!$tahunAjaran) {
      echo json_encode([
        'success' => false,
        'message' => 'Data tahun ajaran tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'tahun_ajaran' => $tahunAjaran]);
    exit;
  }

  public function update()
  {
    try {
      if($_SERVER['REQUEST_METHOD'] !== "POST"){
        header("Location: " . 'admin/tahun-ajaran');
        exit;
      }

      if(!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])){
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'] ?? '';
      $data['nama'] = $_POST['nama'] ?? '';
      $data['tanggal_mulai'] = $_POST['tanggal_mulai'] ?? '';
      $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'nama' => 'required|unique:tahun_ajaran,nama,' . $data['id'],
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after:tanggal_mulai',
      ]);

      if($validator->fails()){
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $this->model('Semester')->update($data);
      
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
      header('Location: ' . BASE_URL . '/admin/pegawai');
      exit;
    }
    
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if(!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)){
      echo json_encode([
        'success' => false,
        'message' => 'CSRF Token tidak valid!'
      ]);
      exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? '';

    try{
      $tahunAjaranModel = $this->model('TahunAjaran');
      $semesterModel = $this->model('Semester');

      $tahunAjaran = $tahunAjaranModel->findById($id);
      if(!$tahunAjaran){
        echo json_encode(['success' => false, 'message' => 'Data tidak di temukan.']);
        exit;
      }

      $newStatus = (int) $tahunAjaran['is_active'] === 1 ? 0 : 1;

      $this->pdo->beginTransaction();

      if($newStatus === 1){
        $semesterModel = $semesterModel->deactiveAll();
      }else{
        $semesterModel->deactiveByTahunAjaran($id);
      }

      $tahunAjaranModel->toggle($id, $newStatus);

      $this->pdo->commit();

      $message = $newStatus === 1 ? 'Data berhasil di aktifkan.' : "Data berhasil di nonaktifkan.";

      echo json_encode(['success' => true, 'message' => $message]);
      exit;
    }catch(Throwable $e){
      if($this->pdo->inTransaction()){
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
    $tahun_ajaran = $this->model('TahunAjaran')->suggestion($keyword);

    echo json_encode(['tahun_ajaran' => $tahun_ajaran]);
    exit;
  }
}