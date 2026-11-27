<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $user = User::findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash']) || $user['status'] !== 'active') {
                $this->render('login', ['error' => 'Invalid email or password.']);
                return;
            }

            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            Session::create((int) $user['id']);

            header('Location: dashboard/index.php');
            exit;
        }

        $this->render('login');
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                $this->render('register', ['error' => 'Enter a valid name, email, and an 8-character password.']);
                return;
            }

            if (User::emailExists($email)) {
                $this->render('register', ['error' => 'An account with this email already exists.']);
                return;
            }

            $userId = User::create(compact('name', 'email', 'phone', 'password'));

            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['pending_user_id'] = $userId;
            $_SESSION['pending_user_email'] = strtolower($email);

            header('Location: verify-otp.php');
            exit;
        }

        $this->render('register');
    }

    public function otp(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $userId = (int) ($_SESSION['pending_user_id'] ?? 0);

            if ($userId > 0) {
                $_SESSION['user_id'] = $userId;
                $user = User::findById($userId);
                $_SESSION['user_name'] = $user['name'] ?? 'Account holder';
                Session::create($userId);
                unset($_SESSION['pending_user_id'], $_SESSION['pending_user_email']);

                header('Location: dashboard/index.php');
                exit;
            }
        }

        $this->render('verify-otp');
    }
}
