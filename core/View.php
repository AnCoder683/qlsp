<?php

class View {

    public static function render($path, $data = []) {

        extract($data);

        require "views/$path.php";

    }

}