<?php
// Configuración de errores para desarrollo
if (file_exists(__DIR__ . '/.env')) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// Cargar autoload de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

 

// Cargar configuración
$config = require __DIR__ . '/config/config.php';

// Inicializar dependencias
$jwtManager = new PUI\Auth\JWTManager($config['jwt']);
$authMiddleware = new PUI\Middleware\AuthMiddleware($jwtManager, $config['debug']);

// Inicializar controladores
$authController = new PUI\Controllers\AuthController($jwtManager, $config);
$reporteController = new PUI\Controllers\ReporteController($config);

// Router
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Eliminar base path si existe (ajustar según configuración del servidor)

// $basePath = '/asecam/api_pui';  // Cambia esto
$basePath = '/ws/pui';

if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

// Enrutamiento
try {
    switch ($path) {
        case '/login':
            if ($requestMethod === 'POST') {
                $authController->login();
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido. Use POST']);
            }
            break;
            
        case '/activar-reporte-prueba':
            if ($requestMethod === 'POST') {
                $payload = $authMiddleware->procesar();
                if ($payload) {
                    $reporteController->activarReportePrueba();
                }
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido. Use POST']);
            }
            break;
            
        case '/activar-reporte':
            if ($requestMethod === 'POST') {
                $payload = $authMiddleware->procesar();
                if ($payload) {
                    $reporteController->activarReporte();
                }
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido. Use POST']);
            }
            break;
            
        case '/desactivar-reporte':
            if ($requestMethod === 'POST') {
                $payload = $authMiddleware->procesar();
                if ($payload) {
                    $reporteController->desactivarReporte();
                }
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido. Use POST']);
            }
            break;
            
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint no encontrado']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error interno del servidor',
        'mensaje' => $e->getMessage()
    ]);
}