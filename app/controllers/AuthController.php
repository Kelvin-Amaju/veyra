<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->render('login');
    }

    public function register(): void
    {
        $this->render('register');
    }

    public function otp(): void
    {
        $this->render('verify-otp');
    }
}
