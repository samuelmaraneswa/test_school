<?php
namespace App\Middleware;

class RoleMiddleware{
  public static function handle(string $role): void
  {
    if($_SESSION['role'] !== $role){
      http_response_code(403);
      exit('Akses ditolak');
    }
  }
}