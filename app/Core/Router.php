<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler): void {
        $regex = "#^" . preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern) . "$#";
        $this->routes[] = [$method, $regex, $handler];
    }
public function dispatch(string $method, string $uri): void {
    // اجعل المسار يبدأ من index.php
    $path = parse_url($uri, PHP_URL_PATH);

    // اجعل كل شيء بعد index.php
    $scriptName = '/event-backend/public/index.php'; // عدلي حسب مجلد مشروعك
    if (str_starts_with($path, $scriptName)) {
        $path = substr($path, strlen($scriptName));
        if ($path === '') $path = '/';
    }

    foreach ($this->routes as [$m, $regex, $handler]) {
        if ($m === $method && preg_match($regex, $path, $matches)) {
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            call_user_func($handler, $params);
            return;
        }
    }

    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Not Found"]);
}





    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    
    }



    
}
