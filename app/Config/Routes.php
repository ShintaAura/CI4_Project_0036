<?php

use CodeIgniter\Router\RouteCollection;

$routes->setDefaultController('Dashboard');
$routes->setDefaultMethod('index');

$routes->get('/', 'Dashboard::index');
$routes->get('/profil-mahasiswa', 'Mahasiswa::profil');
