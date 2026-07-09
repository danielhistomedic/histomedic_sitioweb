<?php
/**
 * HistoMedic - Front Controller & Router
 */

// Error logging setup (In development we display them; in production we log them)
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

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
