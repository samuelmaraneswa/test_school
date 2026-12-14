<?php 

namespace App\Controllers\Admin\StrukturKurikulum;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Middleware\AuthMiddleware;
use PDO;
use Override;
use Throwable;

class KurikulumMerdekaController extends Controller{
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
      $limit = 10;

      $keyword = trim($_GET['keyword'] ?? '');
      if ($keyword !== '') {
        $totalRows = $this->model('KurikulumMerdeka')->countSearch($keyword);
      } else {
        $totalRows = $this->model('KurikulumMerdeka')->countAll();
      }

      $totalPages = max(1, (int) ceil($totalRows / $limit));
      $page = min($page, $totalPages);

      if ($keyword !== '') {
        $kurikulumMerdeka = $this->model('KurikulumMerdeka')->search($keyword, $page, $limit);
      } else {
        $kurikulumMerdeka = $this->model('KurikulumMerdeka')->getAll($page, $limit);
      }

      if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode([
          'kurikulumMerdeka' => $kurikulumMerdeka,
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
      error_log("GetAll Kelas: " . $e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }

    $data['mapel'] = $this->model('MataPelajaran')->getAllWithoutPagination();

    $this->dashboardView('admin/struktur-kurikulum/kurikulum-merdeka/index', $data);
  }

  public function store()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header('Location: ' . '/admin/struktur-kurikulum/kurikulum-merdeka');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF token tidak valid!']);
        exit;
      }

      $data['kurikulum_id'] =  2;
      $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
      $data['tingkat'] = $_POST['tingkat'] ?? '';
      $data['fase'] = $_POST['fase'] ?? '';
      $data['jenis'] = $_POST['jenis'] ?? '';

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'kurikulum_id' => 'required|exists:kurikulum,id',
        'mapel_id' => 'required|exists:mata_pelajaran,id',
        'tingkat' => 'required|in:X,XI,XII',
        'fase' => 'required|in:E,F',
        'jenis' => 'required|in:wajib,pilihan',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $kurikulumMerdeka = $this->model('KurikulumMerdeka');

      if ($kurikulumMerdeka->cekUniqueStruktur($data['kurikulum_id'], $data['mapel_id'], $data['tingkat'])) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'mapel_id' => 'Data sudah tersedia.'
          ]
        ]);
        exit;
      }

      $kurikulumMerdeka->insert($data);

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
    $kurikulumMerdeka = $this->model('KurikulumMerdeka')->findById($id);
    if (!$kurikulumMerdeka) {
      echo json_encode([
        'success' => false,
        'message' => 'Data tidak ditemukan.'
      ]);
      exit;
    }

    echo json_encode(['success' => true, 'kurikulumMerdeka' => $kurikulumMerdeka]);
    exit;
  }

  public function update()
  {
    try {
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Location: " . 'admin/struktur-kurikulum/kurikulum-merdeka');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode(['message' => 'CSRF Token tidak valid!']);
        exit;
      }

      $data['id'] = $_POST['id'] ?? '';
      $data['kurikulum_id'] = (int) 2;
      $data['mapel_id'] = $_POST['mapel_id'] ?? 0;
      $data['tingkat'] = $_POST['tingkat'] ?? '';
      $data['fase'] = $_POST['fase'] ?? '';
      $data['jenis'] = $_POST['jenis'] ?? '';;

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'id' => 'required',
        'kurikulum_id' => 'required|exists:kurikulum,id',
        'mapel_id' => 'required|exists:mata_pelajaran,id',
        'tingkat' => 'required|in:X,XI,XII',
        'fase' => 'required|in:E,F',
        'jenis' => 'required|in:wajib,pilihan',
      ]);

      if ($validator->fails()) {
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $kurikulumMerdeka = $this->model('KurikulumMerdeka');

      if ($kurikulumMerdeka->cekUniqueStruktur($data['kurikulum_id'], $data['mapel_id'], $data['tingkat'], $data['id'])) {
        echo json_encode([
          'success' => false,
          'errors' => [
            'mapel_id' => 'Data sudah tersedia.'
          ]
        ]);
        exit;
      }

      $this->model('kurikulumMerdeka')->update($data);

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
      header('Location: ' . BASE_URL . '/admin/struktur-kurikulum/kurikulum-merdeka');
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

    try {
      $kurikulumMerdekaModel = $this->model('KurikulumMerdeka');

      $kurikulumMerdeka = $kurikulumMerdekaModel->findById($id);
      if (!$kurikulumMerdeka) {
        echo json_encode(['success' => false, 'message' => 'Data tidak di temukan.']);
        exit;
      }

      $newStatus = (int) $kurikulumMerdeka['is_active'] === 1 ? 0 : 1;

      $kurikulumMerdekaModel->toggle($id, $newStatus);

      $message = $newStatus === 1 ? "Data berhasil di aktfikan" : "Data berhasil di nonaktifkan.";

      echo json_encode([
        'success' => true,
        'message' => $message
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
    $kurikulumMerdeka = $this->model('KurikulumMerdeka')->suggestion($keyword);

    echo json_encode(['kurikulumMerdeka' => $kurikulumMerdeka]);
    exit;
  }
}