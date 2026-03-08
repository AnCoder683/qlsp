<?php

require_once __DIR__ . '/View.php';

class BaseController {

    public function view($path, $data = []) {

        View::render($path, $data);

    }

}