<?php
require_once "env.php";

$url = $_GET['url'] ?? 'landing';

switch ($url) {
    case 'panel':
        require "views/panel.php";
        break;

    case (preg_match('/detalle\/(.+)/', $url, $m) ? true : false):
        $chipid = $m[1];
        require "views/detalle.php";
        break;

    default:
        require "views/landing.php";
}
