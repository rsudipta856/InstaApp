<?php
class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if ($url && file_exists(__DIR__ . '/controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        require_once __DIR__ . '/controllers/' . $this->controller . '.php';

        try {
            $this->controller = new $this->controller;
        } catch (Throwable $e) {
            $this->renderError($e);
            return;
        }

        $url = $url ? array_values($url) : [];
        if (!empty($url)) {
            $methodName = str_replace('-', ' ', $url[0]);
            $methodName = str_replace(' ', '', ucwords($methodName));
            $methodName = lcfirst($methodName);
            if (method_exists($this->controller, $methodName)) {
                $this->method = $methodName;
                unset($url[0]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        try {
            call_user_func_array([$this->controller, $this->method], $this->params);
        } catch (Throwable $e) {
            $this->renderError($e);
        }
    }

    protected function renderError(Throwable $e) {
        http_response_code(500);
        echo '<h1>Terjadi masalah pada server</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    }

    protected function parseUrl() {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = strtok($uri, '?');
        $uri = trim($uri, '/');
        if (!$uri) {
            return [];
        }
        $url = filter_var($uri, FILTER_SANITIZE_URL);
        return explode('/', $url);
    }
}
