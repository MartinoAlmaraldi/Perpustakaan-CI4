<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route redirect ke login
$routes->get('/', function() {
    if (session()->get('logged_in')) {
        return redirect()->to(base_url('dashboard'));
    }
    return redirect()->to(base_url('auth/login'));
});

$routes->group('auth', [], function ($routes) {
    $routes->get('login', '\Modules\Auth\Controllers\AuthController::login');
    $routes->post('login', '\Modules\Auth\Controllers\AuthController::login');
    $routes->get('register', '\Modules\Auth\Controllers\AuthController::register');
    $routes->post('register', '\Modules\Auth\Controllers\AuthController::register');
    $routes->get('logout', '\Modules\Auth\Controllers\AuthController::logout');
    $routes->get('test-db', '\Modules\Auth\Controllers\AuthController::testDb');
    $routes->get('reset-passwords', '\Modules\Auth\Controllers\AuthController::resetPasswords');
});

// Protected routes - memerlukan login (gunakan filter auth)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    
    // Dashboard routes
    $routes->get('dashboard', '\Modules\Dashboard\Controllers\DashboardController::index');

    // Users routes (hanya admin yang dapat mengakses)
    $routes->group('users', [], function ($routes) {
        $routes->get('/', '\Modules\Users\Controllers\UsersController::index');
        $routes->get('create', '\Modules\Users\Controllers\UsersController::create');
        $routes->post('create', '\Modules\Users\Controllers\UsersController::create');
        $routes->get('edit/(:num)', '\Modules\Users\Controllers\UsersController::edit/$1');
        $routes->post('edit/(:num)', '\Modules\Users\Controllers\UsersController::edit/$1');
        $routes->get('delete/(:num)', '\Modules\Users\Controllers\UsersController::delete/$1');
        $routes->post('delete/(:num)', '\Modules\Users\Controllers\UsersController::delete/$1');
        $routes->post('reset-password/(:num)', '\Modules\Users\Controllers\UsersController::resetPassword/$1');
    });

    // Books routes
    $routes->group('books', [], function ($routes) {
        $routes->get('/', '\Modules\Books\Controllers\BooksController::index');
        $routes->get('create', '\Modules\Books\Controllers\BooksController::create');
        $routes->post('create', '\Modules\Books\Controllers\BooksController::create');
        $routes->get('edit/(:num)', '\Modules\Books\Controllers\BooksController::edit/$1');
        $routes->post('edit/(:num)', '\Modules\Books\Controllers\BooksController::edit/$1');
        $routes->get('delete/(:num)', '\Modules\Books\Controllers\BooksController::delete/$1');
        $routes->post('delete/(:num)', '\Modules\Books\Controllers\BooksController::delete/$1');
    });

    // Transactions routes
    $routes->group('transactions', [], function ($routes) {
        $routes->get('/', '\Modules\Transactions\Controllers\TransactionsController::index');
        $routes->get('borrow', '\Modules\Transactions\Controllers\TransactionsController::borrow');
        $routes->post('borrow', '\Modules\Transactions\Controllers\TransactionsController::borrow');
        $routes->get('return/(:num)', '\Modules\Transactions\Controllers\TransactionsController::return/$1');
        $routes->post('return/(:num)', '\Modules\Transactions\Controllers\TransactionsController::return/$1');
        $routes->get('export-pdf', '\Modules\Transactions\Controllers\TransactionsController::exportPdf');
    });
    
});