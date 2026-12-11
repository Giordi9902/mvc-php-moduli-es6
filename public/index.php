<?php
declare(strict_types=1);

// Con php -S i file che esistono davvero (CSS, JavaScript) li serve il server; tutto il resto passa da qui.
if (PHP_SAPI === "cli-server" && is_file(__DIR__ . parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH))) {
    return false;
}

define("APP_DIR", dirname(__DIR__) . "/app");
define("PUBLIC_DIR", __DIR__);

// App\Controllers\AuthController  ->  app/Controllers/AuthController.php
spl_autoload_register(function (string $classe): void {
    if (str_starts_with($classe, "App\\")) {
        require APP_DIR . "/" . str_replace("\\", "/", substr($classe, 4)) . ".php";
    }
});

use App\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;

session_start();

$router = new Router();
$router->get("/", [HomeController::class, "index"]);
$router->get("/login", [AuthController::class, "form"]);
$router->post("/api/login", [AuthController::class, "login"]);
$router->post("/api/logout", [AuthController::class, "logout"]);
$router->get("/dashboard", [DashboardController::class, "index"]);
$router->get("/api/stats", [DashboardController::class, "stats"]);

$router->dispatch($_SERVER["REQUEST_METHOD"], parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
