<?php
namespace App\Middlewares;

use Flight;

class AuthMiddleware
{
    public function before(): bool
    {
        if (empty($_SESSION['user'])) {
            Flight::redirect('/login');
            return false;
        }
        return true;
    }
}
