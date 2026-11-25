<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use finfo;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

class PegawaiController extends Controller{
  public function __construct(PDO $pdo)
  {
    parent::__construct($pdo);

    AuthMiddleware::handle();
  }

  // public function index()
  // {
  //   $keyword = trim($_GET['keyword'] ?? '');
  //   $page = (int) ($_GET['page'] ?? 1);
  //   $limit = 2;

  //   if ($keyword !== '') {
  //     $totalRows = $this->model('Pegawai')->countSearch($keyword);
  //     $pegawai = $this->model('Pegawai')->search($keyword, $page, $limit);
  //   } else {
  //     $totalRows = $this->model('Pegawai')->countAll();
  //     $pegawai = $this->model('Pegawai')->getAll($page, $limit);
  //   }

  //   $totalPages = max(1, ceil($totalRows / $limit));
  //   $page = min($page, $totalPages);

  //   echo json_encode([
  //     'users' => $pegawai,
  //     'pagination' => [
  //       'current_page' => $page,
  //       'total_rows' => $totalRows,
  //       'limit' => $limit,
  //       'total_pages' => $totalPages
  //     ]
  //   ]);
  // }

  public function index()
  {
    $keyword = trim($_GET['keyword'] ?? '');
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $limit = 2;

    if ($keyword !== '') {
      $totalRows = $this->model('Pegawai')->countSearch($keyword);
      $pegawai = $this->model('Pegawai')->search($keyword, $page, $limit);
    } else {
      $totalRows = $this->model('Pegawai')->countAll();
      $pegawai = $this->model('Pegawai')->getAll($page, $limit);
    }

    $totalPages = max(1, (int) ceil($totalRows / $limit));
    $page = min($page, $totalPages);

    if (
      !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
      strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) {

      echo json_encode([
        'users' => $pegawai,
        'pagination' => [
          'current_page' => $page,
          'total_rows' => $totalRows,
          'limit' => $limit,
          'total_pages' => $totalPages
        ]
      ]);

      return;
    }

    $this->dashboardView('admin/pegawai/index');
  }

  public function tambah()
  {
    $jabatan = $this->model('Jabatan')->getAll();

    $this->dashboardView('admin/pegawai/tambah', ['jabatan' => $jabatan]);
  }

  public function generateKode()
  {
    $prefix = 'ANV' . date('Ym');

    $pegawaiModel = $this->model('Pegawai');
    $kode_pegawai = $pegawaiModel->generateKodePegawai($prefix);

    echo json_encode([
      'kode_pegawai' => $kode_pegawai
    ]);
  } 
  
  private function createThumbnail(string $source, string $destination, string $extension): bool
  {
    if(!extension_loaded('gd')) return false;

    $info = getimagesize($source);

    if($info === false) return false;

    $image = match($info['mime']){
      'image/jpeg' => imagecreatefromjpeg($source),
      'image/png' => imagecreatefrompng($source),
      'image/webp' => imagecreatefromwebp($source),
      default => false,
    };

    if(!$image) return false;

    $width = imagesx($image);
    $height = imagesy($image);

    $scale = min(300 / $width, 300 / $height, 1);

    $newWidth = max(1, (int) round($width * $scale));
    $newHeight = max(1, (int) round($height * $scale));

    $thumb = imagecreatetruecolor($newWidth, $newHeight);

    if(in_array($info['mime'], ['image/png', 'image/webp'], true)){
      imagealphablending($thumb, false);
      imagesavealpha($thumb, true);

      $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
      imagefill($thumb, 0, 0, $transparent);
    }

    imagecopyresampled(
      $thumb, $image,
      0, 0, 0, 0,
      $newWidth, $newHeight,
      $width, $height
    );

    $saved = match ($info['mime']) {
      'image/jpeg' => imagejpeg($thumb, $destination, 80),
      'image/png'  => imagepng($thumb, $destination, 6),
      'image/webp' => imagewebp($thumb, $destination, 80),
      default      => false,
    };

    return $saved;
  }

  // public function store()
  // {
  //   $avatar = null;
  //   $avatarPath = null;
  //   $thumbPath = null;

  //   try {
  //     if ($_SERVER['REQUEST_METHOD'] !== "POST") {
  //       header('Location: ' . BASE_URL . '/admin/pegawai');
  //       exit;
  //     }

  //     if (
  //       !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
  //       !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
  //     ) {
  //       echo json_encode([
  //         'success' => false,
  //         'message' => 'CSRF Token tidak valid!'
  //       ]);
  //       exit;
  //     }

  //     $data['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
  //     $data['login_id'] = trim($_POST['login_id'] ?? '');
  //     $data['kode_pegawai'] = trim($_POST['kode_pegawai'] ?? '');
  //     $data['role'] = trim($_POST['role'] ?? '');
  //     $data['jabatan'] = trim($_POST['jabatan'] ?? '');
  //     $data['nik'] = trim($_POST['nik'] ?? '') ?: null;
  //     $data['jenis_kelamin'] = $_POST['jenis_kelamin'] ?? '';
  //     $data['tempat_lahir'] = trim($_POST['tempat_lahir'] ?? '') ?: null;
  //     $data['tanggal_lahir'] = trim($_POST['tanggal_lahir'] ?? '') ?: null;
  //     $data['alamat'] = trim($_POST['alamat'] ?? '') ?: null;
  //     $data['no_hp'] = trim($_POST['no_hp'] ?? '') ?: null;
  //     $data['email'] = trim($_POST['email'] ?? '') ?: null;
  //     $data['tipe_akun'] = 'pegawai';

  //     // PERBAIKAN 1: Proses upload hanya jika pengguna memilih file.
  //     if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
  //       $file = $_FILES['avatar'];

  //       // PERBAIKAN: Periksa error upload terlebih dahulu.
  //       if ($file['error'] !== UPLOAD_ERR_OK) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'Upload gambar gagal.']
  //         ]);
  //         exit;
  //       }

  //       $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
  //       $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
  //       $maxSize = 5 * 1024 * 1024;

  //       $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  //       if (!in_array($extension, $allowedExtensions, true)) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.']
  //         ]);
  //         exit;
  //       }

  //       // PERBAIKAN 2: Periksa MIME dan tutup resource finfo.
  //       $finfo = finfo_open(FILEINFO_MIME_TYPE);

  //       if ($finfo === false) {
  //         throw new RuntimeException('Gagal memeriksa tipe file.');
  //       }

  //       $mime = finfo_file($finfo, $file['tmp_name']);
  //       finfo_close($finfo);

  //       if (!in_array($mime, $allowedMimes, true)) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'File harus berupa gambar JPEG, PNG, atau WEBP.']
  //         ]);
  //         exit;
  //       }

  //       if (getimagesize($file['tmp_name']) === false) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'File yang diunggah bukan gambar yang valid.']
  //         ]);
  //         exit;
  //       }

  //       if ($file['size'] > $maxSize) {
  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'Ukuran maksimal gambar adalah 5 MB.']
  //         ]);
  //         exit;
  //       }

  //       $uploadDir = __DIR__ . '/../../../public/assets/images/users/avatar/';
  //       $thumbDir = $uploadDir . 'thumb/';

  //       if (
  //         !is_dir($uploadDir) &&
  //         !mkdir($uploadDir, 0755, true) &&
  //         !is_dir($uploadDir)
  //       ) {
  //         throw new RuntimeException('Gagal membuat folder avatar.');
  //       }

  //       if (
  //         !is_dir($thumbDir) &&
  //         !mkdir($thumbDir, 0755, true) &&
  //         !is_dir($thumbDir)
  //       ) {
  //         throw new RuntimeException('Gagal membuat folder thumbnail.');
  //       }

  //       $filename = uniqid('avatar_', true) . '.' . $extension;

  //       $avatarPath = $uploadDir . $filename;
  //       $thumbPath = $thumbDir . $filename;

  //       // PERBAIKAN 3: Jangan membuat thumbnail jika upload gagal.
  //       if (!move_uploaded_file($file['tmp_name'], $avatarPath)) {
  //         throw new RuntimeException('Gagal memindahkan gambar ke folder avatar.');
  //       }

  //       // PERBAIKAN 4: Jika thumbnail gagal, bersihkan kedua file.
  //       if (!$this->createThumbnail($avatarPath, $thumbPath, $extension)) {
  //         if (file_exists($avatarPath)) {
  //           unlink($avatarPath);
  //         }

  //         if (file_exists($thumbPath)) {
  //           unlink($thumbPath);
  //         }

  //         $avatarPath = null;
  //         $thumbPath = null;

  //         echo json_encode([
  //           'success' => false,
  //           'errors' => ['avatar' => 'Gagal membuat thumbnail gambar.']
  //         ]);
  //         exit;
  //       }

  //       // Simpan nama avatar hanya setelah upload dan thumbnail berhasil.
  //       $avatar = $filename;
  //     }

  //     $data['avatar'] = $avatar;

  //     $userModel = $this->model('User');

  //     $errors = [];

  //     if ($data['nik'] && $userModel->findByNik($data['nik'])) {
  //       $errors['nik'] = 'NIK sudah digunakan.';
  //     }

  //     if ($data['email'] && $userModel->findByEmail($data['email'])) {
  //       $errors['email'] = 'Email sudah digunakan.';
  //     }

  //     // PERBAIKAN 5: Validasi gagal setelah upload harus membersihkan file.
  //     if (!empty($errors)) {
  //       if ($avatarPath && file_exists($avatarPath)) {
  //         unlink($avatarPath);
  //       }

  //       if ($thumbPath && file_exists($thumbPath)) {
  //         unlink($thumbPath);
  //       }

  //       echo json_encode([
  //         'success' => false,
  //         'errors' => $errors
  //       ]);
  //       exit;
  //     }

  //     $pegawaiModel = $this->model('Pegawai');

  //     $user_id = $userModel->insert($data);

  //     $data['user_id'] = $user_id;

  //     $pegawaiModel->insert($data);

  //     echo json_encode([
  //       'success' => true,
  //       'message' => 'Data berhasil ditambahkan.'
  //     ]);
  //     exit;
  //   } catch (\Throwable $e) {

  //     // PERBAIKAN 6: Jika terjadi exception, hapus avatar dan thumbnail.
  //     if ($avatarPath && file_exists($avatarPath)) {
  //       unlink($avatarPath);
  //     }

  //     if ($thumbPath && file_exists($thumbPath)) {
  //       unlink($thumbPath);
  //     }

  //     // Catat detail error di server, bukan dikirim ke pengguna.
  //     error_log($e->getMessage());

  //     echo json_encode([
  //       'success' => false,
  //       'message' => 'Terjadi kesalahan saat menambahkan data pegawai.'
  //     ]);
  //     exit;
  //   }
  // }

  public function store() 
  {
    $avatar = null;
    $avatarPath = null;
    $thumbPath = null;
    
    try{
      if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header('Location: ' . BASE_URL . '/admin/pegawai');
        exit;
      }

      if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo json_encode([
          'message' => 'CSRF Token tidak valid!'
        ]);
        exit;
      }

      $data['nama_lengkap'] = $_POST['nama_lengkap'] ?? '';
      $data['login_id'] = $_POST['login_id'] ?? '';
      $data['kode_pegawai'] = $_POST['kode_pegawai'] ?? '';
      $data['role'] = $_POST['role'] ?? '';
      $data['jabatan_id'] = $_POST['jabatan_id'] ?? '';
      $data['nik'] = trim($_POST['nik'] ?? '') ?: null;
      $data['jenis_kelamin'] = $_POST['jenis_kelamin'] ?? '';
      $data['tempat_lahir'] = trim($_POST['tempat_lahir'] ?? '') ?: null;
      $data['tanggal_lahir'] = trim($_POST['tanggal_lahir'] ?? '') ?: null;
      $data['alamat'] = trim($_POST['alamat'] ?? '') ?: null;
      $data['no_hp'] = trim($_POST['no_hp'] ?? '') ?: null;
      $data['email'] = trim($_POST['email'] ?? '') ?: null;
      $data['tipe_akun'] = 'pegawai';

      if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK){
        $file = $_FILES['avatar'];

        $allowedExtensions = ['jpg','jpeg','png','webp'];
        $maxSize = 5 * 1024 * 1024;

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if(!in_array($extension, $allowedExtensions)){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'Extension must be in jpg, jpeg, png and webp']
          ]);
          exit;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if(!in_array($mime, $allowedMimes, true)){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'File harus berupa gambar JPEG, JPG atau WEBP']
          ]);
          exit;
        }

        if(getimagesize($file['tmp_name']) === false){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'File yang di upload bukan gambar yang valid!']
          ]);
          exit;
        }

        if($file['size'] > $maxSize){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'Ukuran max 5MB!']
          ]);
          exit;
        }

        $uploadDir = __DIR__ . '/../../../public/assets/images/users/avatar/';
        $thumbDir = $uploadDir. 'thumb/';

        if(!is_dir($uploadDir)){
          mkdir($uploadDir, 0755, true);
        }

        if (!is_dir($thumbDir)) {
          mkdir($thumbDir, 0755, true);
        }

        $filename = uniqid('avatar_', true) . '.' . $extension;
        $avatarPath = $uploadDir . $filename;
        $thumbPath = $thumbDir . $filename;

        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath)) {
          throw new RuntimeException('Gagal mengupload avatar.');
        }

        $avatar = $filename;
        
        if (!$this->createThumbnail($avatarPath, $thumbPath, $extension)) {
          throw new RuntimeException('Gagal membuat thumbnail.');
        }
      }

      $data['avatar'] = $avatar;

      $userModel = $this->model('User');

      $errors = [];
      if($data['nik'] && $userModel->findByNik($data['nik'])){
        $errors['nik'] = "NIK sudah di gunakan.";
      }

      if($data['email'] && $userModel->findByEmail($data['email'])){
        $errors['email'] = "Email sudah digunakan.";
      }

      if(!empty($errors)){
        echo json_encode([
          'success' => false,
          'errors' => $errors
        ]);
        exit;
      }

      $pegawaiModel = $this->model('Pegawai');

      $user_id = $userModel->insert($data);
      $data['user_id'] = $user_id;
      $pegawaiModel->insert($data);

      echo json_encode([  
        'success' => true,
        'message' => 'Data berhasil di tambahkan.'
      ]);
      exit;
    } catch (\Throwable $e) {
      if ($avatarPath && file_exists($avatarPath)) {
        unlink($avatarPath);
      }

      if ($thumbPath && is_file($thumbPath)) {
        unlink($thumbPath);
      }

      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  // public function list()
  // {
  //   $page = (int) ($_GET['page'] ?? 1);
  //   $limit = 2;

  //   $totalRows = $this->model('Pegawai')->countAll(); 

  //   $totalPages = max(1, ceil($totalRows / $limit));
  //   $page = min($page, $totalPages);

  //   $users = $this->model('Pegawai')->getAll($page, $limit);

  //   echo json_encode([
  //     'users' => $users,
  //     'pagination' => [
  //       'current_page' => $page,
  //       'total_rows' => $totalRows,
  //       'limit' => $limit,
  //       'total_pages' => $totalPages
  //     ]
  //   ]); 
  // }

  public function detail(int $id)
  {
    $data['user'] = $this->model('Pegawai')->getDetail($id);

    $this->dashboardView('admin/pegawai/detail', $data);
  }
  
  public function edit(int $id)
  {
    $data['user'] = $this->model('Pegawai')->getDetail($id);
    $data['jabatan'] = $this->model('Jabatan')->getAll();

    $this->dashboardView('admin/pegawai/edit', $data);
  }

  public function update()
  {
    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
      header('Location: ' . BASE_URL . '/admin/pegawai');
      exit;
    }

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
      echo json_encode([
        'message' => 'CSRF Token tidak valid!'
      ]);
      exit;
    }

    $data['id'] = $_POST['id'] ?? ''; 
    $data['nama_lengkap'] = $_POST['nama_lengkap'] ?? '';
    $data['login_id'] = $_POST['login_id'] ?? '';
    $data['kode_pegawai'] = $_POST['kode_pegawai'] ?? '';
    $data['jabatan_id'] = $_POST['jabatan_id'] ?? '';
    $data['role'] = $_POST['role'] ?? '';
    $data['nik'] = trim($_POST['nik'] ?? '') ?: null;
    $data['jenis_kelamin'] = $_POST['jenis_kelamin'] ?? '';
    $data['tempat_lahir'] = trim($_POST['tempat_lahir'] ?? '') ?: null;
    $data['tanggal_lahir'] = trim($_POST['tanggal_lahir'] ?? '') ?: null;
    $data['alamat'] = trim($_POST['alamat'] ?? '') ?: null;
    $data['no_hp'] = trim($_POST['no_hp'] ?? '') ?: null;
    $data['email'] = trim($_POST['email'] ?? '') ?: null;
    $data['tipe_akun'] = 'pegawai';

    $avatar = null;
    $newAvatarPath = null;
    $newThumbnailPath = null;

    try {
      $userModel = $this->model('User');

      $user = $userModel->findById($data['id']);
      if(!$user){
        echo json_encode([
          'success' => false,
          'message' => 'Data user tidak di temukan!'
        ]);
        exit;
      }

      $data['avatar'] = $user['avatar'];

      $errors = [];
      if ($data['nik'] && $userModel->findByNik($data['nik'], $data['id'])) {
        $errors['nik'] = "NIK sudah digunakan.";
      }

      if ($data['email'] && $userModel->findByEmail($data['email'], $data['id'])) {
        $errors['email'] = "Email sudah digunakan.";
      }

      if (!empty($errors)) {
        echo json_encode([
          'success' => false,
          'errors' => $errors
        ]);
        exit;
      }

      if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['avatar'];

        $allowedExtensions = ['jpg','jpeg','png','webp'];
        $maxSize = 5 * 1024 * 1024;

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if(!in_array($extension, $allowedExtensions, true)){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.']
          ]);
          exit;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if(!in_array($mime, $allowedMimes, true)){
          echo json_encode([
            'success' => false,
            'errors' => [
              'avatar' => 'File harus berupa gambar JPG, JPEG, atau WEBP.'
            ]
          ]);
          exit;
        }

        if(getimagesize($file['tmp_name']) === false){
          echo json_encode([
            'success' => false,
            'errors' => [
              'avatar' => 'File yang diupload bukan gambar yang valid.'
            ]
          ]);
          exit;
        }

        if($file['size'] > $maxSize){
          echo json_encode([
            'success' => false,
            'errors' => ['avatar' => 'Ukuran gambar maksimal 5 MB.']
          ]);
          exit;
        }

        $uploadDir = __DIR__ . "/../../../public/assets/images/users/avatar/";
        $thumbDir = $uploadDir . "thumb/";

        if(!is_dir($uploadDir)){ mkdir($uploadDir, 0755, true);}

        if (!is_dir($thumbDir)) {mkdir($thumbDir, 0755, true);}

        $avatar = uniqid('avatar_', true) . '.' . $extension;
        $newAvatarPath = $uploadDir . $avatar;
        $newThumbnailPath = $thumbDir . $avatar;

        if(!move_uploaded_file($file['tmp_name'], $newAvatarPath)){
          echo json_encode([
            'success' => false,
            'errors' => [
              'avatar' => 'Gagal mengupload gambar.'
            ]
          ]);
          exit;
        }

        if (!$this->createThumbnail(
          $newAvatarPath,
          $newThumbnailPath,
          $extension
        )) {
          throw new RuntimeException('Gagal membuat thumbnail.');
        }

        $data['avatar'] = $avatar;
      }

      $userModel->update($data);

      $this->model('Pegawai')->update($data);

      if ($avatar !== null) {
        $oldAvatar = $user['avatar'] ?? null;

        if ($oldAvatar) {
          $uploadDir = __DIR__ . "/../../../public/assets/images/users/avatar/";

          $oldFile = $uploadDir . $oldAvatar;
          $oldThumbnail = $uploadDir . "thumb/" . $oldAvatar;

          if (is_file($oldFile)) {
            unlink($oldFile);
          }

          if (is_file($oldThumbnail)) {
            unlink($oldThumbnail);
          }
        }
      }

      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil diupdate.'
      ]);
    } catch (\Throwable $e) {
      if ($newAvatarPath && is_file($newAvatarPath)) {
        unlink($newAvatarPath);
      }

      if ($newThumbnailPath && is_file($newThumbnailPath)) {
        unlink($newThumbnailPath);
      }

      error_log($e->getMessage());

      echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan.'
      ]);
      exit;
    }
  }

  public function delete()
  {
    set_error_handler(function ($severity, $message, $file, $line) {
      throw new \ErrorException($message, 0, $severity, $file, $line);
    });

    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
      header('Location: ' . BASE_URL . '/admin/pegawai');
      exit;
    }

    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
      echo json_encode([
        'message' => 'CSRF Token tidak valid!'
      ]);
      exit;
    }

    $userId = $_POST['id'] ?? '';
    // echo json_encode(['id' => $userId]);
    // return;
    
    try{
      $user = $this->model('User')->findUserIdById($userId);
      // echo json_encode(['user' => $user]);
      // exit;

      if (!$user) {
        echo json_encode([
          'success' => false,
          'message' => 'Data user tidak ditemukan.'
        ]);
        exit;
      }

      $this->model('User')->delete($user['id']);
      
      echo json_encode([
        'success' => true,
        'message' => 'Data berhasil di nonaktifkan!.'
      ]);
    } catch (\Throwable $e) {
      error_log($e->getMessage());
      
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
    $users = $this->model('User')->suggestion($keyword);

    echo json_encode(['users' => $users]);
  }

  // public function search()
  // {
  //   $keyword = trim($_GET['keyword'] ?? '');
  //   $page = (int) ($_GET['page'] ?? 1);
  //   $limit = 2;

  //   $totalRows = $this->model('Pegawai')->countSearch($keyword);

  //   $totalPages = max(1, ceil($totalRows / $limit));
  //   $page = min($page, $totalPages);

  //   echo json_encode([
  //     'users' => $this->model('Pegawai')->search($keyword, $page, $limit),
  //     'pagination' => [
  //       'current_page' => $page,
  //       'total_rows' => $totalRows,
  //       'limit' => $limit,
  //       'total_pages' => $totalPages
  //     ]
  //   ]);
  // }
}