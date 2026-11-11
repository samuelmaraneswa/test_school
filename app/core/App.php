<?php

namespace App\Core;

use PDO;

class App
{
  private object $controller;
  private string $method = 'index';
  private array $params = [];

  private PDO $pdo;

  public function __construct()
  {
    $database = new Database;
    $this->pdo = $database->connect();

    error_log('REQUEST URI: ' . $_SERVER['REQUEST_URI']);
    $url = $this->parseURL();

    // Controller dalam subfolder
    // if (isset($url[0], $url[1])) {

    //   $folder = ucfirst($url[0]);
    //   $controller = ucfirst($url[1]) . 'Controller';

    //   $controllerClass = "App\\Controllers\\{$folder}\\{$controller}";

    //   if (class_exists($controllerClass)) {

    //     $this->controller = new $controllerClass();

    //     unset($url[0], $url[1]);

    //     $url = array_values($url);
    //   }
    // }
    if (isset($url[0])) {

      $folder = ucfirst($url[0]);

      // Default controller untuk folder
      if (!isset($url[1])) {
        $url[1] = 'dashboard';
      }

      $controller = str_replace(
        ' ',
        '',
        ucwords(str_replace(['_', '-'], ' ', $url[1]))
      ) . 'Controller';

      $controllerClass = "App\\Controllers\\{$folder}\\{$controller}";

      if (class_exists($controllerClass)) {

        $this->controller = new $controllerClass($this->pdo);

        unset($url[0], $url[1]);

        $url = array_values($url);
      }
    }

    // Controller root
    if (!isset($this->controller)) {

      $controllerName = isset($url[0])
        ? ucfirst($url[0]) . 'Controller'
        : 'HomeController';

      $controllerClass = "App\\Controllers\\{$controllerName}";

      if (class_exists($controllerClass)) {

        $this->controller = new $controllerClass($this->pdo);

        unset($url[0]);

        $url = array_values($url);
      
      } else {

        throw new \Exception("Controller '{$controllerClass}' tidak ditemukan.");
      }
    }

    // Method
    if (isset($url[0]) && method_exists($this->controller, $url[0])) {

      $this->method = $url[0];

      unset($url[0]);
    }

    // Params
    $this->params = $url ? array_values($url) : [];

    call_user_func_array(
      [$this->controller, $this->method],
      $this->params
    );
  }

  private function parseURL(): array
  {
    if (isset($_GET['url'])) {

      $url = trim($_GET['url'], '/');
      $url = filter_var($url, FILTER_SANITIZE_URL);

      return explode('/', $url);
    }

    return [];
  }
}
