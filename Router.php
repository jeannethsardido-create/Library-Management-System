<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\BookController;
use App\Controllers\BorrowController;
use App\Controllers\DashboardController;
use App\Controllers\ReportController;
use App\Controllers\ReservationController;
use App\Controllers\StudentController;

final class Router
{
    public function dispatch(string $method, string $route): void
    {
        $routes = [
            'login' => [AuthController::class, 'login'],
            'logout' => [AuthController::class, 'logout'],
            'dashboard' => [DashboardController::class, 'index'],
            'students' => [StudentController::class, 'index'],
            'students-save' => [StudentController::class, 'save'],
            'books' => [BookController::class, 'index'],
            'books-save' => [BookController::class, 'save'],
            'borrow' => [BorrowController::class, 'borrow'],
            'return' => [BorrowController::class, 'return'],
            'reservations' => [ReservationController::class, 'index'],
            'reports' => [ReportController::class, 'index'],
        ];

        if (!isset($routes[$route])) {
            http_response_code(404);
            exit('Page not found.');
        }

        [$class, $action] = $routes[$route];
        (new $class())->$action();
    }
}
