<?php

class Router {

    private $routes = [];

    // função pra registrar rota GET
    public function get($route, $action) {
        $this->routes['GET'][] = [$route, $action];
    }

    // função pra registrar rota POST
    public function post($route, $action) {
        $this->routes['POST'][] = [$route, $action];
    }

    // função pra registrar rota PUT
    public function put($route, $action) {
        $this->routes['PUT'][] = [$route, $action];
    }

    // função pra registrar rota DELETE
    public function delete($route, $action) {
        $this->routes['DELETE'][] = [$route, $action];
    }

    // função que roda e chama o controller certo
    public function run() {
        $method = $_SERVER['REQUEST_METHOD']; // pega o método da requisição (GET, POST...)
        $url = '/' . ($_GET['url'] ?? ''); // pega a url da requisição

        foreach ($this->routes[$method] ?? [] as [$route, $action]) {
            // transforma a rota com {id} em regex pra capturar o id da url
            $pattern = preg_replace('/\{id\}/', '([0-9]+)', $route);
            $pattern = "#^$pattern$#";

            // testa se a url bate com a rota
            if (preg_match($pattern, $url, $params)) {
                array_shift($params); // tira a url inteira do array, fica só o id
                list($controller, $methodAction) = explode('@', $action); // separa controller e método

                $controller = new $controller(); // cria o controller
                call_user_func_array([$controller, $methodAction], $params); // chama método com parâmetro(s)
                return;
            }
        }

        // se não achou rota, manda 404
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['erro' => 'Rota não encontrada']);
    }
}