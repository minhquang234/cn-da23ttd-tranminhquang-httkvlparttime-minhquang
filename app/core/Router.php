<?php
/** Bộ định tuyến: ghép (phương thức + đường dẫn) với "Controller@hàm". */
class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void  { $this->add('GET', $path, $handler); }
    public function post(string $path, string $handler): void { $this->add('POST', $path, $handler); }

    private function add(string $method, string $path, string $handler): void
    {
        // "/jobs/{id}" -> regex "#^/jobs/([0-9]+)$#"
        $regex = '#^' . preg_replace('#\{[a-z_]+\}#', '([0-9]+)', $path) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $matches)) {
                array_shift($matches);
                [$class, $action] = explode('@', $handler);
                (new $class())->$action(...array_map('intval', $matches));
                return;
            }
        }
        http_response_code(404);
        (new Controller())->render('errors/404', ['title' => 'Không tìm thấy trang']);
    }
}
