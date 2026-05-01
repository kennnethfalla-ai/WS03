<?php

// routes.php
$router->get('/', 'controllers/home.php');
$router->get('/listings', 'controllers/listings/index.php');
$router->get('/listings/create', 'controllers/listings/create.php');
$router->get('/listings/show', 'controllers/error/404.php');
$router->get('/login', 'controllers/error/404.php');
$router->get('/register', 'controllers/error/404.php');