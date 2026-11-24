<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Validator;
use Override;
use PDOException;
use Throwable;

class AuthController extends Controller{
  public function index(){
    csrf_token();

    $this->authView('/auth/login');
  }

  public function login()
  {
    if($_SERVER['REQUEST_METHOD'] !== "POST"){
      header("Location: " . BASE_URL . "/auth");
      exit;
    }

    if(!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])){
      echo json_encode([
        'message' => 'csrf_invalid'
      ]);
      exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $userModel = $this->model('User');
    $user = $userModel->findByUsername($username);
    
    if(!$user){
      echo json_encode([
        'message' => 'Username atau password salah!'
      ]);
      exit;
    }
    
    if(!password_verify($password, $user['password'])){
      echo json_encode([
        'message' => 'Username atau password salah!'
      ]);
      exit;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    $_SESSION['must_change_password'] = (bool) $user['must_change_password'];
    if($_SESSION['must_change_password']){
      echo json_encode([
        'redirect' => BASE_URL . '/auth/changePassword'
      ]);
      exit;
    }

    $redirect = match($user['role']){
      'admin' => BASE_URL . '/admin',
      'tu' => BASE_URL . '/tu',
    };

    echo json_encode([
      'redirect' => $redirect
    ]);
  } 

  public function logout(){
    session_unset();
    session_destroy();

    header('Location: ' . BASE_URL . '/auth');
    exit;
  }

  public function changePassword(){
    $this->authView('auth/change-password');
  }

  public function updatePassword()
  {
    try{
      if($_SERVER['REQUEST_METHOD'] !== "POST"){
        header("Location: " . BASE_URL . '/auth/changePassword');
        exit;
      }

      if(!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])){
        echo json_encode(['message' => 'CSRF token tidak valid!']);
        exit;
      }

      $data['password_lama'] = $_POST['password_lama'];
      $data['password_baru'] = $_POST['password_baru'];
      $data['confirm_password'] = $_POST['confirm_password'];

      $validator = new Validator($this->pdo, $data);
      $validator->validate([
        'password_lama' => 'required',
        'password_baru' => 'required|min:8|letters_numbers',
        'confirm_password' => 'required|same:password_baru',
      ]);

      if($validator->fails()){
        echo json_encode([
          'success' => false,
          'errors' => $validator->errors()
        ]);
        exit;
      }

      $user = $this->model('User')->findById($_SESSION['user_id']);
      if(!$user || !password_verify($data['password_lama'], $user['password'])){
        echo json_encode([
          'success' => false,
          'errors' => ['password_lama' => 'Password lama tidak sesuai']
        ]);
        exit;
      }

      $this->model('User')->updatePass($data['password_baru'], $user['id']);

      $redirect = match ($user['role']) {
        'admin' => BASE_URL . '/admin',
        'tu' => BASE_URL . '/tu',
      };

      echo json_encode([
        'success' => true,
        'message' => 'Password berhasil di perbaharui',
        'redirect' => $redirect
      ]);
    } catch (PDOException $e) {
      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
    } catch (Throwable $e) {
      echo json_encode([
        'success' => false,
        'errors' => $e->getMessage()
      ]);
    }
  }
}