<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class RiwayatPenugasanController extends Controller
{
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
      $limit = 20;
      $keyword = trim($_GET['keyword'] ?? '');
      if ($keyword !== '') {
        $totalRows = $this->model('RiwayatPenugasan')->countSearch($keyword);
      } else {
        $totalRows = $this->model('RiwayatPenugasan')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $riwayatPenugasan = $this->model('RiwayatPenugasan')->search($keyword, $page, $limit);
      } else {
        $riwayatPenugasan = $this->model('RiwayatPenugasan')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'riwayatPenugasan' => $riwayatPenugasan,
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
    $data['penugasan'] = $this->model('Penugasan')->getAllWithoutPagination();
    $data['kelas'] = $this->model('Kelas')->getAllWithoutPagination();
    $data['tahun_ajaran'] = $this->model('TahunAjaran')->getAllWithoutPagination();

    $this->dashboardView('admin/riwayat-penugasan/index', $data);
  }

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/riwayat-penugasan');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['pegawai_id'] = $_POST['pegawai_id'] ?? 0;
      $data['penugasan_id'] = $_POST['penugasan_id'] ?? 0;
      $data['kelas_id'] = !empty($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
      $data['tahun_id'] = $_POST['tahun_id'] ?? 0;

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'pegawai_id' => 'required|exists:pegawai,id',
        'penugasan_id' => 'required|exists:jenis_penugasan,id',
        'kelas_id' => $data['penugasan_id'] == 1 ? 'required|exists:kelas,id' : 'nullable|exists:kelas,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $modelRiwayatPenugasan = $this->model('RiwayatPenugasan');

      if($data['penugasan_id'] == 1){
        if($modelRiwayatPenugasan->cekUniqueWaliPegawai((int) $data['pegawai_id'], (int) $data['tahun_id'])){
          echo json_encode([
            'success' => false,
            'errors' => [
              'pegawai_id' => 'Pegawai sudah menjadi wali kelas pada tahun ajaran ini.'
            ]
          ]);
          exit;
        }

        if($modelRiwayatPenugasan->cekUniqueWaliKelas((int) $data['kelas_id'], (int) $data['tahun_id'])){
          echo json_encode([
            'success' => false,
            'errors' => [
              'kelas_id' => 'Kelas sudah memiliki wali kelas pada tahun ajaran ini.'
            ]
          ]);
          exit;
        }
      }

      $this->model('RiwayatPenugasan')->insert($data);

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
    $riwayat_penugasan = $this->model('RiwayatPenugasan')->getById($id);
    if (!$riwayat_penugasan) {
      echo json_encode([
        'success' => false,
        'message' => 'Data tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'riwayat_penugasan' => $riwayat_penugasan]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/riwayat-penugasan');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'];
      $data['pegawai_id'] = $_POST['pegawai_id'];
      $data['penugasan_id'] = $_POST['penugasan_id'];
      $data['kelas_id'] = !empty($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
      $data['tahun_id'] = $_POST['tahun_id'];

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'pegawai_id' => 'required|exists:pegawai,id',
        'penugasan_id' => 'required|exists:jenis_penugasan,id',
        'kelas_id' => $data['kelas_id'] === 1 ? 'required|exists:kelas,id' : 'nullable|exists:kelas,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $modelRiwayatPenugasan = $this->model('RiwayatPenugasan');

      if ($data['penugasan_id'] == 1) {
        if ($modelRiwayatPenugasan->cekUniqueWaliPegawai((int) $data['pegawai_id'], (int) $data['tahun_id'], (int) $data['id'])) {
          echo json_encode([
            'success' => false,
            'errors' => [
              'pegawai_id' => 'Pegawai sudah menjadi wali kelas pada tahun ajaran ini.'
            ]
          ]);
          exit;
        }

        if ($modelRiwayatPenugasan->cekUniqueWaliKelas((int) $data['kelas_id'], (int) $data['tahun_id'], (int) $data['id'])) {
          echo json_encode([
            'success' => false,
            'errors' => [
              'kelas_id' => 'Kelas sudah memiliki wali kelas pada tahun ajaran ini.'
            ]
          ]);
          exit;
        }
      }

      $this->model('RiwayatPenugasan')->update($data);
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
    $riwayat_penugasan = $this->model('RiwayatPenugasan')->suggestion($keyword);

    echo json_encode(['riwayat_penugasan' => $riwayat_penugasan]);
    exit;
  }
}
