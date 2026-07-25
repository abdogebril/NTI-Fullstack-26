<?php

namespace Abdullah\Mvc;

class App
{
    private string $url;
    private string $controller = 'Home';
    private string $method = 'index';
    private array $params = [];

    /** Controllers reachable without being logged in */
    private array $publicControllers = ['Auth'];

    public function __construct(Request $request)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->url = $request->QueryString();

        $this->bootUrl();
        $this->guard();
        $this->callMethod();
    }

    private function bootUrl(): void
    {
        $url = trim($this->url, '/');

        if ($url === '') {
            return;
        }

        $urlArray = explode('/', $url);

        if (!empty($urlArray[0])) {
            $this->controller = ucfirst($urlArray[0]);
        }

        if (!empty($urlArray[1])) {
            $this->method = $urlArray[1];
        }

        $this->params = array_slice($urlArray, 2);
    }

    private function guard(): void
    {
        $isPublic = in_array($this->controller, $this->publicControllers, true);

        if (!$isPublic && empty($_SESSION['customer_id'])) {
            header('Location: index.php?Auth/login');
            exit();
        }
    }

    private function callMethod(): void
    {
        $controllerClass = "Abdullah\\Mvc\\Controllers\\" . $this->controller . "Controller";

        if (!class_exists($controllerClass)) {
            http_response_code(404);
            echo "Controller '{$this->controller}' not found";
            return;
        }

        $object = new $controllerClass;

        if (!method_exists($object, $this->method)) {
            http_response_code(404);
            echo "Method '{$this->method}' not found in {$this->controller}Controller";
            return;
        }

        call_user_func_array([$object, $this->method], $this->params);
    }
}
