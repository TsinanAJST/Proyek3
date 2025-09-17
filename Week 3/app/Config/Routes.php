<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Mahasiswa::index');
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/(:num)', 'Mahasiswa::show/$1');
$routes->get('mahasiswa/create', 'Mahasiswa::create');
$routes->post('mahasiswa', 'Mahasiswa::store');
$routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->get('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');
$routes->get('mahasiswa/search', 'Mahasiswa::search');
$routes->get('template', 'Template::index');
$routes->get('login', 'Auth::login');
$routes->match(['get','post'], 'auth/attempt', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');
$routes->get('admin', 'Admin::index');
$routes->get('courses', 'Course::index');
$routes->get('courses/(:num)', 'Course::show/$1');
$routes->get('courses/create', 'Course::create');
$routes->post('courses', 'Course::store');
$routes->get('courses/edit/(:num)', 'Course::edit/$1');
$routes->post('courses/update/(:num)', 'Course::update/$1');
$routes->get('courses/delete/(:num)', 'Course::delete/$1');
$routes->get('admin', 'Admin::index', ['as' => 'admin']);
$routes->post('courses/store', 'Course::store');
$routes->get('mahasiswa/dashboard', 'Mahasiswa::dashboard');
$routes->get('enrollments', 'Enrollment::index');
$routes->get('enrollments/enroll/(:num)', 'Enrollment::enroll/$1');
$routes->get('enrollments', 'Enrollment::index');
$routes->get('enrollments/enroll/(:num)', 'Enrollment::enroll/$1');
$routes->get('enrollments/delete/(:num)', 'Enrollment::delete/$1');






