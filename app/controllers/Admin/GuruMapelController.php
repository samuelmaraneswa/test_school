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
}