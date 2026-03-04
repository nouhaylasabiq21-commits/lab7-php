<?php

// src/Controller/BaseController.php

namespace App\Controller;

use App\Core\Response;
use App\Core\View;

class BaseController {

    protected $view;
    protected $response;

    public function __construct(View $view, Response $response) {
        $this->view = $view;
        $this->response = $response;
    }

    protected function render(string $view, array $params = []) {
        $this->view->render($view, $params);
    }

    protected function redirect(string $url, int $status = 302) {
        $this->response->redirect($url, $status);
    }

    protected function json($data, int $status = 200) {
        $this->response->json($data, $status);
    }

    protected function e(string $s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }

}
