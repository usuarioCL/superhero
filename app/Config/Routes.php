<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Reportes
$routes->get('/reporte/r1', 'ReporteController::index');
$routes->get('/reporte/r2', 'ReporteController::reporte2');
$routes->get('/reporte/r3', 'ReporteController::reporte3');


$routes->get('/filtros', 'FiltrosController::index');
$routes->post('/filtros/generarPDF', 'FiltrosController::generarPDF');
$routes->post('/filtros/generarPDFIndividual/(:num)', 'FiltrosController::generarPDFIndividual/$1');
$routes->get('/filtros/generarPDFIndividual/(:num)', 'FiltrosController::generarPDFIndividual/$1');

$routes->post('/filtros/ajax', 'FiltrosController::buscarAjax');
$routes->post('/filtros/autocompletado', 'FiltrosController::autocompletado');

// Rutas para reporte por género
$routes->get('/filtros/reporteGender', 'FiltrosController::reporteGender');
$routes->post('/filtros/generarPDFGender', 'FiltrosController::generarPDFGender');

// Rutas para reporte por publisher
$routes->get('/filtros/reportePublisher', 'FiltrosController::reportePublisher');
$routes->get('/filtros/getPublishersData', 'FiltrosController::getPublishersData');
$routes->post('/filtros/generarPDFPublisher', 'FiltrosController::generarPDFPublisher');

// Rutas para análisis de peso
$routes->get('/filtros/reporteWeight', 'FiltrosController::reporteWeight');
$routes->get('/filtros/getWeightData', 'FiltrosController::getWeightData');
$routes->get('/filtros/generarPDFWeight', 'FiltrosController::generarPDFWeight');