<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Antrian::index');

foreach (['selanjutnya', 'manual', 'ulang'] as $aksi) {
    $routes->post("antrian/$aksi", "Antrian::$aksi", ['filter' => 'csrf']);
}
