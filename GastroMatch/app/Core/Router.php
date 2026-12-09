<?php
namespace App\Core;
class Router {
    private array $routes = [];
    public function get(string $path, array $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, array $handler): void { $this->routes['POST'][$path] = $handler; }
    public function dispatch(string $method, string $uri): void {
        $uri = '/' . trim($uri, '/'); if ($uri === '//') $uri = '/';
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $names = [];
            $pattern = preg_replace_callback('/\{([a-zA-Z0-9_]+)\}/', function($m) use (&$names) {
                $names[] = $m[1]; return '([0-9]+)';
            }, $route);
            if (preg_match('#^' . $pattern . '/?$#', $uri, $matches)) {
                array_shift($matches); [$class, $action] = $handler;
                $controller = new $class();
                call_user_func_array([$controller, $action], array_map('intval', $matches));
                return;
            }
        }
        http_response_code(404);
        echo '<main style="font:16px system-ui;padding:3rem"><h1>Essa página não foi encontrada</h1><a href="' . htmlspecialchars(function_exists('url') ? url('/') : '/') . '">Voltar ao GastroMatch</a></main>';
    }
}
