<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class JadwalPelajaranController extends Controller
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
        $totalRows = $this->model('JadwalPelajaran')->countSearch($keyword);
      } else {
        $totalRows = $this->model('JadwalPelajaran')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $jadwalPelajaran = $this->model('JadwalPelajaran')->search($keyword, $page, $limit);
      } else {
        $jadwalPelajaran = $this->model('JadwalPelajaran')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'jadwalPelajaran' => $jadwalPelajaran,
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
      error_log("GetAll Jadwal Pelajaran: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }

    $data['pegawai'] = $this->model('Pegawai')->getAllWithoutPagination();
    $data['mapel'] = $this->model('MataPelajaran')->getAllWithoutPagination();
    $data['kelas'] = $this->model('Kelas')->getAllWithoutPagination();
    $data['semester'] = $this->model('Semester')->getNameWithTahun();
    $data['tahun_ajaran'] = $this->model('TahunAjaran')->getAllWithoutPagination();

    $this->dashboardView('admin/jadwal-pelajaran/index', $data);
  }

  public function suggestionMapel()
  {
    $keyword = trim($_GET['keyword'] ?? '');
    $mapel = $this->model('MataPelajaran')->suggestionForJadwalPelajaran($keyword);

    echo json_encode(['success' => true, 'mapel' => $mapel]);
    exit;
  }

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . '/admin/jadwal-pelajaran');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['hari'] = $_POST['hari'] ?? '';
      $data['jam_mulai'] = $_POST['jam_mulai'] ?? '';
      $data['jam_selesai'] = $_POST['jam_selesai'] ?? '';
      $data['kelas_id'] = $_POST['kelas_id'] ?? 0;
      $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
      $data['pegawai_id'] = $_POST['pegawai_id'] ?? 0;
      $data['semester_id'] = $_POST['semester_id'] ?? '';
      $data['tahun_id'] = $_POST['tahun_id'] ?? 0;

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'hari' => 'required',
        'jam_mulai' => 'required|time',
        'jam_selesai' => 'required|time|after:jam_mulai',
        'kelas_id' => 'required|exists:kelas,id',
        'mapel_id' => 'required|exists:mata_pelajaran,id',
        'pegawai_id' => 'required|exists:pegawai,id',
        'semester_id' => 'required|exists:semester,id',
        'tahun_id' => 'required|exists:tahun_ajaran,id',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $semesterModel = $this->model('Semester');
      if(!$semesterModel->cekSemesterTahunAjaran($data['semester_id'], $data['tahun_id'])){
        echo json_encode([
          'success' => false,
          'errors' => [
            'semester_id' => 'Semester tidak sesuai dengan tahun ajaran yang dipilih.'
          ]
        ]);
        exit;
      }

      $jadwalPelajaranModel = $this->model('JadwalPelajaran');
      if($jadwalPelajaranModel->cekJadwalKelas($data['hari'], $data['jam_mulai'], $data['jam_selesai'], $data['kelas_id'], $data['semester_id'], $data['tahun_id'])){
        echo json_encode([
          'success' => false,
          'errors' => [
            'jam_mulai' => 'Kelas sudah memiliki jadwal pada rentang waktu tersebut.'
          ]
        ]);
        exit;
      }
      
      if($jadwalPelajaranModel->cekJadwalGuru($data['pegawai_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $data['semester_id'], $data['tahun_id'])){
        echo json_encode([
          'success' => false,
          'errors' => [
            'pegawai_id' => 'Guru sudah memiliki jadwal pada rentang waktu tersebut.'
          ]
        ]);
        exit;
      }

      $data['riwayat_guru_mapel_id'] = $this->model('GuruMapel')->getRiwayatGuruMapelId($data['pegawai_id'], $data['mapel_id'], $data['kelas_id'], $data['tahun_id']);
      if(!$data['riwayat_guru_mapel_id']){
        echo json_encode([
          'success' => false,
          'errors' => [
            'mapel_id' => 'Sesuaikan data dengan guru mata pelajaran.'
          ]
        ]);
        exit;
      }

      $jadwalPelajaranModel->insert($data);
      echo json_encode([
        'success' => true,
        'message' => "Data berhasil di tambahkan."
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

  // public function show(int $id)
  // {
  //   $riwayat_penugasan = $this->model('RiwayatPenugasan')->getById($id);
  //   if (!$riwayat_penugasan) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => 'Data tidak ditemukan.'
  //     ]);
  //     exit;
  //   }

  //   echo json_encode(['success' => true, 'riwayat_penugasan' => $riwayat_penugasan]);
  //   exit;
  // }

  // public function update()
  // {
  //   try {
  //     if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  //       header("Location: " . 'admin/riwayat-penugasan');
  //       exit;
  //     }

  //     if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
  //       echo json_encode(['message' => 'CSRF Token tidak valid!']);
  //       exit;
  //     }

  //     $data['id'] = $_POST['id'];
  //     $data['pegawai_id'] = $_POST['pegawai_id'];
  //     $data['penugasan_id'] = $_POST['penugasan_id'];
  //     $data['kelas_id'] = !empty($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
  //     $data['tahun_id'] = $_POST['tahun_id'];

  //     $validator = new Validator($this->pdo, $data);
  //     $validator->validate([
  //       'id' => 'required',
  //       'pegawai_id' => 'required|exists:pegawai,id',
  //       'penugasan_id' => 'required|exists:jenis_penugasan,id',
  //       'kelas_id' => $data['kelas_id'] === 1 ? 'required|exists:kelas,id' : 'nullable|exists:kelas,id',
  //       'tahun_id' => 'required|exists:tahun_ajaran,id',
  //     ]);

  //     if ($validator->fails()) {
  //       echo json_encode([
  //         'success' => false,
  //         'errors' => $validator->errors()
  //       ]);
  //       exit;
  //     }

  //     $modelRiwayatPenugasan = $this->model('RiwayatPenugasan');

  //     if ($data['penugasan_id'] == 1) {
  //       if ($modelRiwayatPenugasan->cekUniqueWaliPegawai((int) $data['pegawai_id'], (int) $data['tahun_id'], (int) $data['id'])) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => [
  //             'pegawai_id' => 'Pegawai sudah menjadi wali kelas pada tahun ajaran ini.'
  //           ]
  //         ]);
  //         exit;
  //       }

  //       if ($modelRiwayatPenugasan->cekUniqueWaliKelas((int) $data['kelas_id'], (int) $data['tahun_id'], (int) $data['id'])) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => [
  //             'kelas_id' => 'Kelas sudah memiliki wali kelas pada tahun ajaran ini.'
  //           ]
  //         ]);
  //         exit;
  //       }
  //     }

  //     $this->model('RiwayatPenugasan')->update($data);
  //     echo json_encode([
  //       'success' => true,
  //       'message' => 'Data berhasil di perbaharui.'
  //     ]);
  //     exit;
  //   } catch (Throwable $e) {
  //     if ($e->getCode() === '23000' && $e->errorInfo[1] === 1062) {
  //       echo json_encode([
  //         'success' => false,
  //         'message' => 'Data sudah ada.'
  //       ]);
  //       exit;
  //     }

  //     echo json_encode([
  //       'success' => false,
  //       'message' => $e->getMessage()
  //     ]);
  //     exit;
  //   }
  // }

  // public function suggestion()
  // {
  //   $keyword = trim($_GET['keyword'] ?? '');
  //   $riwayat_penugasan = $this->model('RiwayatPenugasan')->suggestion($keyword);

  //   echo json_encode(['riwayat_penugasan' => $riwayat_penugasan]);
  //   exit;
  // }
}
