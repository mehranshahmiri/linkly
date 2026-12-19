<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Pages::home');
$routes->match(['GET', 'POST'], 'signup', 'Auth::signup');
$routes->match(['GET', 'POST'], 'login', 'Auth::login');
$routes->post('logout', 'Auth::logout');
$routes->group('dashboard', ['filter' => 'auth'], static function ($r) {
    $r->get('/', 'Dashboard::index');
    $r->post('token', 'Dashboard::token');
    $r->post('token/revoke', 'Dashboard::revoke');
    $r->post('order', 'Dashboard::order');
    $r->post('delete', 'Dashboard::deleteAccount');
    $r->post('profile', 'Dashboard::profile');
    $r->post('photo', 'Dashboard::photo');
    $r->post('photo/remove', 'Dashboard::removePhoto');
    $r->post('links', 'Dashboard::add');
    $r->post('links/(:num)', 'Dashboard::update/$1');
    $r->post('links/(:num)/delete', 'Dashboard::delete/$1');
    $r->post('links/(:num)/move/(up|down)', 'Dashboard::move/$1/$2');
});
$routes->get('privacy', 'Pages::legal/privacy');
$routes->get('cookie-policy', 'Pages::legal/cookies');
$routes->get('data-policy', 'Pages::legal/data');
$routes->get('sitemap.xml', 'Pages::sitemap');
$routes->get('terms', 'Pages::legal/terms');
$routes->get('developers', 'Pages::developers');
$routes->group('api/v1', static function ($r) {
    $r->match(['GET', 'PATCH'], 'me', 'Api::me');
    $r->match(['GET', 'POST'], 'links', 'Api::links');
    $r->put('links/order', 'Api::order');
    $r->match(['PATCH', 'DELETE'], 'links/(:num)', 'Api::link/$1');
});
$routes->get('go/(:num)', 'Pages::go/$1');
$routes->get('([a-zA-Z0-9_]+)', 'Pages::show/$1'); // keep last
