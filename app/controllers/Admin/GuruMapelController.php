<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class GuruMapelController extends Controller{
  #[Override]
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  public function index()
  {
    try{
      $page = max(1, (int) ($_GET['page'] ?? 1));
      $limit = 8;

      $keyword = trim($_GET['keyword'] ?? '');
      if ($keyword !== '') {
        $totalRows = $this->model('GuruMapel')->countSearch($keyword);
      } else {
        $totalRows = $this->model('GuruMapel')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $guruMapel = $this->model('GuruMapel')->search($keyword, $page, $limit);
      } else {
        $guruMapel = $this->model('GuruMapel')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'guru_mapel' => $guruMapel,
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
      error_log("GetAll Guru Mapel: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }

    $data['pegawai'] = $this->model('Pegawai')->getName();
    $data['kurikulum'] = $this->model('Kurikulum')->getAll();
    $data['kelas'] = $this->model('Kelas')->getAllWithoutPagination();
    $data['tahun_ajaran'] = $this->model('TahunAjaran')->getAllWithoutPagination();

    $this->dashboardView('admin/guru-mapel/index', $data);
  }

  public function loadMapel() 
  {
    try{
      $data['kurikulum_id'] = (int) ($_GET['kurikulum_id'] ?? 0);
      $data['tingkat'] = trim($_GET['tingkat'] ?? '');

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'kurikulum_id' => 'required|exists:kurikulum,id',
        'tingkat' => 'required|in:X,XI,XII',
      ]);

      if($validator->fails()){
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $mapel = $this->model('KurikulumMataPelajaran')->getByKurikulumAndTingkat($data['kurikulum_id'], $data['tingkat']);

      echo json_encode([
        'success' => true,
        'mapel' => $mapel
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

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/guru-mapel');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['pegawai_id'] = $_POST['pegawai_id'] ?? 0;
      $data['kurikulum_id'] = $_POST['kurikulum_id'] ?? 0;
      $data['tingkat'] = $_POST['tingkat'] ?? '';
      $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
      $data['kelas_id'] = $_POST['kelas_id'] ?? 0;
      $data['tahun_id'] = $_POST['tahun_id'] ?? 0;

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'pegawai_id' => 'required|exists:pegawai,id',
        'kurikulum_id' => 'required|exists:kurikulum,id',
        'tingkat' => 'required|in:X,XI,XII',
        'mapel_id' => 'required|exists:mata_pelajaran,id',
        'kelas_id' => 'required|exists:kelas,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $data['kurikulum_mata_pelajaran_id'] = $this->model('KurikulumMataPelajaran')->getKurikulumMapelAndTingkat($data['kurikulum_id'], $data['mapel_id'], $data['tingkat']);

      if (!$data['kurikulum_mata_pelajaran_id']) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'mapel_id' => 'Mata pelajaran tidak tersedia pada kurikulum dan tingkat yang dipilih.'
          ]
        ]);
        exit;
      }

      $modelGuruMapel = $this->model('GuruMapel');
      if ($modelGuruMapel->cekUniqueGuruMapel($data['pegawai_id'], $data['kurikulum_mata_pelajaran_id'], $data['kelas_id'], $data['tahun_id'] )) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'pegawai_id' => 'Data sudah ada.'
          ]
        ]);
        exit;
      }

      $this->model('GuruMapel')->insert($data);

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di tambahkan.'
      ]);
      exit;
    } catch (Throwable $e) {
      if ($e->getCode() === '23000' && $e->errorInfo[1] === 1062) {
        echo json_encode([
          'success' => false,
          'message' => 'Guru tersebut sudah ditugaskan pada mata pelajaran dan kelas di tahun ajaran yang sama.'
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
    $guru_mapel = $this->model('GuruMapel')->getById($id);
    if (!$guru_mapel) {
      echo json_encode([
        'success' => false,
        'message' => 'Data tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'guru_mapel' => $guru_mapel]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/guru-mapel');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'];
      $data['pegawai_id'] = $_POST['pegawai_id'];
      $data['kurikulum_id'] = $_POST['kurikulum_id'];
      $data['tingkat'] = $_POST['tingkat'];
      $data['mapel_id'] = $_POST['mapel_id'];
      $data['kelas_id'] = $_POST['kelas_id'];
      $data['tahun_id'] = $_POST['tahun_id'];

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'pegawai_id' => 'required|exists:pegawai,id',
        'kurikulum_id' => 'required|exists:kurikulum,id',
        'tingkat' => 'required|in:X,XI,XII',
        'mapel_id' => 'required|exists:mata_pelajaran,id',
        'kelas_id' => 'required|exists:kelas,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $data['kurikulum_mata_pelajaran_id'] = $this->model('KurikulumMataPelajaran')->getKurikulumMapelAndTingkat($data['kurikulum_id'], $data['mapel_id'], $data['tingkat']);

      if (!$data['kurikulum_mata_pelajaran_id']) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'mapel_id' => 'Mata pelajaran tidak tersedia pada kurikulum dan tingkat yang dipilih.'
          ]
        ]);
        exit;
      }

      $modelGuruMapel = $this->model('GuruMapel');
      if ($modelGuruMapel->cekUniqueGuruMapel($data['pegawai_id'], $data['kurikulum_mata_pelajaran_id'], $data['kelas_id'], $data['tahun_id'])) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'pegawai_id' => 'Data sudah ada.'
          ]
        ]);
        exit;
      }

      $modelGuruMapel->update($data);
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

  public function suggestion()
  {
    $keyword = trim($_GET['keyword'] ?? '');
    $guruMapel = $this->model('GuruMapel')->suggestion($keyword);

    echo json_encode(['guru_mapel' => $guruMapel]);
    exit;
  }
}