<?php

require 'controllers/AuthController.php';
require 'controllers/HomeController.php';
require 'controllers/BookController.php';

$server = $_SERVER["REQUEST_URI"];

// Session start for all requests
session_start();

if ($server == "/") {
    return HomeController::index();
}

if ($server == "/dashboard") {
    return HomeController::home();
}

if ($server == "/book") {
    $method = $_SERVER["REQUEST_METHOD"];
    
    if ($method == "GET") {
        return BookController::index();
    }
    
    if ($method == "POST") {
        return BookController::store();
    }
}

if ($server == "/create-book") {
    return BookController::create();
}

if (preg_match('/^\/book\/(\d+)\/edit$/', $server, $matches)) {
    return BookController::show($matches[1]);
}

if (preg_match('/^\/book\/(\d+)\/update$/', $server, $matches)) {
    $method = $_SERVER["REQUEST_METHOD"];
    
    if ($method == "POST") {
        return BookController::update($matches[1]);
    }
}

if (preg_match('/^\/book\/(\d+)\/delete$/', $server, $matches)) {
    $method = $_SERVER["REQUEST_METHOD"];
    
    if ($method == "POST") {
        return BookController::destroy($matches[1]);
    }
}

if ($server == "/create-member") {
    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        return AuthController::register();
    }

    return AuthController::store();
}

if ($server == "/logout") {
    return AuthController::destroy();
}

if ($server == "/auth") {
    $method = $_SERVER["REQUEST_METHOD"];

    if ($method == "GET") {
        return AuthController::index();
    }

    return AuthController::auth();
}

return require "views/notFoundPage.php";