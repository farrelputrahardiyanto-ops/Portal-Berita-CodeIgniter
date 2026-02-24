<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(true);

$routes->get('/', 'Home::index');
$routes->get('/about', 'page::about');
$routes->get('/contact', 'page::contact');
$routes->get('/faqs', 'page::faqs');


$routes->get('/news', 'News::index');
$routes->get('/news/(:any)', 'News:viewNews/$1');

$routes->group('admin', function($routes){
    $routes->get('news', 'NewsAdmin::index');
    $routes->get('news/(:segment)/preview', 'Newsadmin::preview/$1');
    $routes->add('news/new', 'NewsAdmin::create');
    $routes->add('news/(:segment)/edit', 'NewsAdmin::edit/$1');
    $routes->get('news/(:segment)/delete', 'NewsAdmin::delete/$1');
});



