<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class StrukturKurikulumController extends Controller{
  #[Override]
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  public function index()
  {
    $this->dashboardView('admin/struktur-kurikulum/index');
  }

  // public function store()
  // {
  //   try {
  //     if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  //       header('Location: ' . '/admin/struktur-kurikulum');
  //       exit;
  //     }

  //     if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
  //       echo json_encode(['message' => 'CSRF token tidak valid!']);
  //       exit;
  //     }

  //     $data['kurikulum_id'] = (int) ($_POST['kurikulum_id'] ?? 0);
  //     $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
  //     $data['tingkat'] = $_POST['tingkat'] ?? '';
  //     $data['fase'] = $_POST['fase'] ?? '';
  //     $data['jenis'] = $_POST['jenis'] ?? '';

  //     $validator = new Validator($this->pdo, $data);
  //     $validator->validate([
  //       'kurikulum_id' => 'required|exists:kurikulum,id',
  //       'mapel_id' => 'required|exists:mata_pelajaran,id',
  //       'tingkat' => 'required|in:X,XI,XII',
  //       'fase' => 'required|in:E,F',
  //       'jenis' => 'required|in:wajib,pilihan',
  //     ]);

  //     if ($validator->fails()) {
  //       echo json_encode([
  //         'success' => false,
  //         'errors' => $validator->errors()
  //       ]);
  //       exit;
  //     }

  //     $strukturKurikulum = $this->model('StrukturKurikulum');

  //     if ($strukturKurikulum->cekUniqueStruktur($data['kurikulum_id'], $data['mapel_id'], $data['tingkat'])) {
  //       echo json_encode([
  //         'success' => false,
  //         'errors' => [
  //           'mapel_id' => 'Data sudah tersedia.'
  //         ]
  //       ]);
  //       exit;
  //     }

  //     $strukturKurikulum->insert($data);

  //     echo json_encode([
  //       'success' => true,
  //       'message' => 'Data berhasil di tambahkan.'
  //     ]);
  //     exit;
  //   } catch (Throwable $e) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => $e->getMessage()
  //     ]);
  //     exit;
  //   }
  // }

  // public function show(int $id)
  // {
  //   $strukturKurikulum = $this->model('StrukturKurikulum')->findById($id);
  //   if (!$strukturKurikulum) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => 'Data tidak ditemukan.'
  //     ]);
  //     exit;
  //   }

  //   echo json_encode(['success' => true, 'strukturKurikulum' => $strukturKurikulum]);
  //   exit;
  // }

  // public function update()
  // {
  //   try {
  //     if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  //       header("Location: " . 'admin/struktur-kurikulum');
  //       exit;
  //     }

  //     if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
  //       echo json_encode(['message' => 'CSRF Token tidak valid!']);
  //       exit;
  //     }

  //     $data['id'] = $_POST['id'] ?? '';
  //     $data['kurikulum_id'] = (int) ($_POST['kurikulum_id'] ?? 0);
  //     $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
  //     $data['tingkat'] = $_POST['tingkat'] ?? '';
  //     $data['fase'] = $_POST['fase'] ?? '';
  //     $data['jenis'] = $_POST['jenis'] ?? '';;

  //     $validator = new Validator($this->pdo, $data);
  //     $validator->validate([
  //       'id' => 'required',
  //       'kurikulum_id' => 'required|exists:kurikulum,id',
  //       'mapel_id' => 'required|exists:mata_pelajaran,id',
  //       'tingkat' => 'required|in:X,XI,XII',
  //       'fase' => 'required|in:E,F',
  //       'jenis' => 'required|in:wajib,pilihan',
  //     ]);

  //     if ($validator->fails()) {
  //       echo json_encode([
  //         'success' => false,
  //         'errors' => $validator->errors()
  //       ]);
  //       exit;
  //     }

  //     $strukturKurikulum = $this->model('StrukturKurikulum');

  //     if ($strukturKurikulum->cekUniqueStruktur($data['kurikulum_id'], $data['mapel_id'], $data['tingkat'], $data['id'])) {
  //       echo json_encode([
  //         'success' => false,
  //         'errors' => [
  //           'mapel_id' => 'Data sudah tersedia.'
  //         ]
  //       ]);
  //       exit;
  //     }

  //     $this->model('StrukturKurikulum')->update($data);

  //     echo json_encode([
  //       'success' => true,
  //       'message' => 'Data berhasil di perbaharui.'
  //     ]);
  //     exit;
  //   } catch (Throwable $e) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => $e->getMessage()
  //     ]);
  //     exit;
  //   }
  // }

  // public function toggle()
  // {
  //   if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  //     header('Location: ' . BASE_URL . '/admin/struktur-kurikulum');
  //     exit;
  //   }

  //   $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

  //   if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => 'CSRF Token tidak valid!'
  //     ]);
  //     exit;
  //   }

  //   $input = json_decode(file_get_contents('php://input'), true);
  //   $id = $input['id'] ?? 0;

  //   try {
  //     $strukturKurikulumModel = $this->model('StrukturKurikulum');

  //     $strukturKurikulum = $strukturKurikulumModel->findById($id);
  //     if (!$strukturKurikulum) {
  //       echo json_encode(['success' => false, 'message' => 'Data tidak di temukan.']);
  //       exit;
  //     }

  //     $newStatus = (int) $strukturKurikulum['is_active'] === 1 ? 0 : 1;

  //     $strukturKurikulumModel->toggle($id, $newStatus);
      
  //     $message = $newStatus === 1 ? "Data berhasil di aktfikan" : "Data berhasil di nonaktifkan.";

  //     echo json_encode([
  //       'success' => true,
  //       'message' => $message
  //     ]);
  //     exit;
  //   } catch (Throwable $e) {
  //     echo json_encode([
  //       'success' => false,
  //       'message' => $e->getMessage()
  //     ]);
  //     exit;
  //   }
  // }
}