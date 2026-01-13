<?php
use Pimple\Container as PimpleContainer;
use Pimple\Psr11\Container as Psr11Container;
use Slim\Factory\AppFactory;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Pagination\Paginator;
use App\Middlewares\CorsMiddleware;
use App\Middlewares\MethodOverrideMiddleware;
use Dotenv\Dotenv;
use App\Services\UserService;

require __DIR__ . '/../vendor/autoload.php';

if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

$pimple = new PimpleContainer();
$pimple[UserService::class] = fn($c) => new UserService();

// (opsional) $pimple[CorsMiddleware::class] = fn($c) => new CorsMiddleware();

$container = new Psr11Container($pimple);

AppFactory::setContainer($container);
$app = AppFactory::createFromContainer($container);

// LOAD ROUTES PERTAMA (sebelum middleware)
(require __DIR__ . '/../routes/index.php')($app);

$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();

$displayError = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';
$app->addErrorMiddleware($displayError, true, true);



// Koneksi ke PostgreSQL (menggunakan ENV)
try {
    $capsule = new Capsule;
    $capsule->addConnection([
        'driver'    => $_ENV['DB_DRIVER'] ?? 'pgsql',
        'host'      => $_ENV['DB_HOST'] ?? '127.0.0.1',
        'database'  => $_ENV['DB_NAME'] ?? 'erpmini',
        'username'  => $_ENV['DB_USERNAME'] ?? 'openpg',
        'password'  => $_ENV['DB_PASSWORD'] ?? 'openpgpwd',
        'charset'   => $_ENV['DB_CHARSET'] ?? 'utf8',
        'prefix'    => $_ENV['DB_PREFIX'] ?? '',
        'schema'    => $_ENV['DB_SCHEMA'] ?? 'public',
        'port'      => (int)($_ENV['DB_PORT'] ?? 5432),
    ]);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
} catch (\Exception $e) {
    error_log('Database connection error: ' . $e->getMessage());
    if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
        // In debug mode, don't fail completely but log the error
        error_log('Stack trace: ' . $e->getTraceAsString());
    }
}

// Setup Paginator untuk mendukung pagination di Eloquent
Paginator::currentPathResolver(function () {
    return isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '/';
});

Paginator::currentPageResolver(function ($pageName = 'page') {
    return isset($_GET[$pageName]) ? (int) $_GET[$pageName] : 1;
});

date_default_timezone_set($_ENV['APP_TZ'] ?? 'Asia/Jakarta');

// Method Override Middleware (untuk PUT request dengan multipart/form-data)
$app->add(new MethodOverrideMiddleware());

// CORS Middleware (harus di paling akhir / luar)
$app->add(new CorsMiddleware());

return $app;
