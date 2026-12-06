<?php
/**
 * HistoMedic - Front Controller & Router
 */

// Load environment variables if .env exists
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            $value = trim($value, '"\'');
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

// Session security setup
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Error logging setup (In development we display them; in production we log them)
// $displayErrors = getenv('DISPLAY_ERRORS') !== false ? (int)getenv('DISPLAY_ERRORS') : 0;
// ini_set('display_errors', $displayErrors);
// ini_set('log_errors', 1);
// error_reporting(E_ALL);

// Capture route parameter
$route = $_GET['route'] ?? 'home';

// Router mappings
switch ($route) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'plataforma':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->plataforma();
        break;

    case 'modulos':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->modulos();
        break;

    case 'normatividad':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->normatividad();
        break;

    case 'planes':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->planes();
        break;

    case 'contacto':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->contacto();
        break;

    case 'promocion':
        require_once __DIR__ . '/controllers/PromotionController.php';
        $controller = new PromotionController();
        $controller->handleRequest();
        break;

    case 'privacidad':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->privacy();
        break;

    case 'terminos':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->terms();
        break;

    case 'submit':
        require_once __DIR__ . '/controllers/LeadController.php';
        $controller = new LeadController();
        $controller->handleRequest();
        break;

    default:
        // Handle 404 Page Not Found
        header("HTTP/1.1 404 Not Found");
        $title = "404 No Encontrado | HistoMedic";
        $metaDescription = "La página que busca no existe.";
        
        require_once __DIR__ . '/views/layout/header.php';
        echo '<section class="legal-page section-padding text-center">
                <div class="container max-w-800 bg-white p-5 rounded shadow">
                    <h1><i class="fa-solid fa-circle-exclamation text-primary" style="font-size: 4rem; margin-bottom: 1rem;"></i><br>404 Página No Encontrada</h1>
                    <p>Lo sentimos, la página que está buscando no existe o ha sido movida.</p>
                    <a href="index.php?route=home" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver al Inicio</a>
                </div>
              </section>';
        require_once __DIR__ . '/views/layout/footer.php';
        break;
}
