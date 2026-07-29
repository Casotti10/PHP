<?php

spl_autoload_register(function (string $className) {
    $caminhoRelativo = str_replace(['ScreenMatch\\', '\\'], ['', '/'], $className);
    require_once __DIR__ . '/src/' . $caminhoRelativo . '.php';
});