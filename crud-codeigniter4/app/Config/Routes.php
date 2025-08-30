<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

// Router Setup
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Application Routes
$routes->get('/', 'Home::index');

// Alumnos CRUD
$routes->get('alumnos', 'AlumnoController::index');
$routes->get('alumnos/create', 'AlumnoController::create');
$routes->post('alumnos/store', 'AlumnoController::store');
$routes->get('alumnos/edit/(:num)', 'AlumnoController::edit/$1');
$routes->post('alumnos/update/(:num)', 'AlumnoController::update/$1');
$routes->get('alumnos/delete/(:num)', 'AlumnoController::delete/$1');

// Rutas para asignaciones de cursos
$routes->get('alumnos/get-cursos/(:num)', 'AlumnoController::getCursos/$1');
$routes->get('alumnos/get-asignados/(:num)', 'AlumnoController::getAsignados/$1');
$routes->post('alumnos/sync-asignaciones', 'AlumnoController::syncAsignaciones');

// Cursos CRUD
$routes->get('cursos', 'CursoController::index');
$routes->get('cursos/create', 'CursoController::create');
$routes->post('cursos/store', 'CursoController::store');
$routes->get('cursos/edit/(:num)', 'CursoController::edit/$1');
$routes->post('cursos/update/(:num)', 'CursoController::update/$1');
$routes->get('cursos/delete/(:num)', 'CursoController::delete/$1');
