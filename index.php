<?php
session_start();

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Laravel-inspired routing
class Router {
    private $routes = [];
    
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        $path = parse_url($uri, PHP_URL_PATH);
        
        // Handle query parameter routing for compatibility
        if ($path === '/' && isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'about':
                    return ['title' => 'About - Joshua I. Menor', 'content' => 'about'];
                case 'portfolio':
                    return ['title' => 'Portfolio - Joshua I. Menor', 'content' => 'portfolio'];
                case 'contact':
                    return ['title' => 'Contact - Joshua I. Menor', 'content' => 'contact'];
                default:
                    return ['title' => 'Joshua I. Menor - BSIT Student Portfolio', 'content' => 'home'];
            }
        }
        
        // Handle path-based routing
        if (isset($this->routes[$method][$path])) {
            return $this->routes[$method][$path]();
        }
        
        // 404 handling
        http_response_code(404);
        return ['title' => 'Page Not Found - Joshua I. Menor', 'content' => '404'];
    }
}

// Route definitions (Laravel-inspired)
$router = new Router();

$router->get('/', function() {
    return ['title' => 'Joshua I. Menor - BSIT Student Portfolio', 'content' => 'home'];
});

$router->get('/about', function() {
    return ['title' => 'About - Joshua I. Menor', 'content' => 'about'];
});

$router->get('/portfolio', function() {
    return ['title' => 'Portfolio - Joshua I. Menor', 'content' => 'portfolio'];
});

$router->get('/contact', function() {
    return ['title' => 'Contact - Joshua I. Menor', 'content' => 'contact'];
});

$router->post('/contact', function() {
    require_once 'contact_process.php';
    // contact_process.php handles the logic and redirects
});

// Resolve current route
$route = $router->resolve();
$title = $route['title'];
$content = $route['content'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Joshua I. Menor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'home' ? 'active' : ''; ?>" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'about' ? 'active' : ''; ?>" href="/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'portfolio' ? 'active' : ''; ?>" href="/portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $content === 'contact' ? 'active' : ''; ?>" href="/contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        <?php include "pages/{$content}.php"; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Joshua I. Menor. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>