<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use Override;
use PDO;
use Throwable;

class SemesterController extends Controller{
  #[Override]
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  public function index()
  {
    try{
      $page = max(1, (int) ($_GET['page'] ?? ''));
      $limit = 2;

      $keyword = trim($_GET['keyword'] ?? '');
      if($keyword !== ''){
        $totalRows = $this->model('Semester')->countSearch($keyword);
      }else{
        $totalRows = $this->model('Semester')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if($keyword !== ''){
        $semester = $this->model('Semester')->search($keyword, $page, $limit);
      }else{
        $semester = $this->model('Semester')->getAll($page, $limit);
      }

      if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
        echo json_encode([
          'semester' => $semester,
          'pagination' => [
            'current_page' => $page,
            'totalRows' => $totalRows,
            'limit' => $limit,
            'total_pages' => $totalPages,
          ],
        ]);
        exit;
      }
    }catch(Throwable $e){
      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    } 

    $tahun_ajaran = $this->model('TahunAjaran')->getAllForSelect();
    
    $this->dashboardView('admin/semester/index', ['tahun_ajaran' => $tahun_ajaran]);
  }

  public function store()
  {
    try{
      if($_SERVER['REQUEST_METHOD'] !== "POST"){
        header('Location: ' . '/admin/semester');
        exit;
      }

      if(!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])){
        echo json_encode(['message' => 'CSRF token tidak valid!']);
        exit;
      }

      $data['tahun_ajaran_id'] = (int) ($_POST['tahun_ajaran_id'] ?? 0);
      $data['nama'] = $_POST['nama'] ?? '';
      $data['tanggal_mulai'] = $_POST['tanggal_mulai'] ?? '';
      $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        'nama' => 'required|in:Ganjil,Genap',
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

      $modelSemester = $this->model('Semester');

      if($modelSemester->cekUniqueSemester($data['tahun_ajaran_id'], $data['nama'])){
        echo json_encode([
          'success' => false,
          'errors' => [
            'nama' => 'Semester sudah tersedia pada tahun ajaran ini.'
          ]
        ]);
        exit;
      }
      
      $modelSemester->insert($data);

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
    $semester = $this->model('Semester')->findById($id);
    if (!$semester) {
      echo json_encode([
        'success' => false,
        'message' => 'Data semester tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'semester' => $semester]);
    exit;
  } 

  public function update()
  {
    try{
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/tahun-ajaran');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'];
      $data['tahun_ajaran_id'] = $_POST['tahun_ajaran_id'];
      $data['nama'] = $_POST['nama'];
      $data['tanggal_mulai'] = $_POST['tanggal_mulai'];
      $data['tanggal_selesai'] = $_POST['tanggal_selesai'];

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        'nama' => 'required|in:Ganjil,Genap',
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

      $modelSemester = $this->model('Semester');

      if($modelSemester->cekUniqueSemester($data['tahun_ajaran_id'], $data['nama'], (int) $data['id'])){
        echo json_encode([
          'success' => false,
          'errors' => ['nama' => 'Semester sudah tersedia pada tahun ajaran ini.']
        ]);
        exit;
      }

      $modelSemester->update($data);
      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di perbaharui.'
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
    $id = $input['id'] ?? 0;

    try{
      $semesterModel = $this->model('Semester');
      $tahunAjaran = $this->model('TahunAjaran');

      $semester = $semesterModel->findById($id);
      if (!$semester) {
        echo json_encode(['success' => false, 'message' => 'Data tidak di temukan.']);
        exit;
      }

      $newStatus = (int) $semester['is_active'] === 1 ? 0 : 1;
      if($newStatus === 1){
        $tahunAjaran = $tahunAjaran->findById((int) $semester['tahun_ajaran_id']);

        if(!$tahunAjaran || (int) $tahunAjaran['is_active'] !== 1){
          echo json_encode([
            'success' => false,
            'message' => 'Aktifkan tahun ajaran terlebih dahulu.'
          ]);
          exit;
        }
      }

      $this->pdo->beginTransaction();

      $semesterModel->toggle($id, $newStatus); 

      $this->pdo->commit();

      $message = $newStatus === 1 ? "Data berhasil di aktfikan" : "Data berhasil di nonaktifkan.";

      echo json_encode([
        'success' => true,
        'message' => $message
      ]);
      exit;
    }catch(Throwable $e){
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
    $semester = $this->model('Semester')->suggestion($keyword);

    echo json_encode(['semester' => $semester]);
    exit;
  }
}