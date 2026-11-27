<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AccountController extends Controller
{
    public function profile(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $userId = (int) ($_SESSION['user_id'] ?? 0);

        if ($userId <= 0) {
            header('Location: ../login.php');
            exit;
        }

        $message = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string) ($_POST['action'] ?? 'update');

            if ($action === 'delete') {
                if (\App\Models\User::softDelete($userId)) {
                    session_unset();
                    session_destroy();
                    header('Location: ../login.php');
                    exit;
                }
                $error = 'Unable to delete this account.';
            } else {
                $name = trim((string) ($_POST['name'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $phone = trim((string) ($_POST['phone'] ?? ''));

                if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Enter a valid name and email address.';
                } else {
                    try {
                        \App\Models\User::updateProfile($userId, compact('name', 'email', 'phone'));
                        $_SESSION['user_name'] = $name;
                        $message = 'Profile updated successfully.';
                    } catch (\DomainException $exception) {
                        $error = $exception->getMessage();
                    }
                }
            }
        }

        $user = \App\Models\User::findById($userId);
        $this->page('account/profile', 'My profile', 'profile', compact('user', 'message', 'error'));
    }

    public function settings(): void
    {
        $this->page('account/settings', 'Settings', 'settings');
    }

    public function security(): void
    {
        $this->page('account/security', 'Security', 'security');
    }

    public function support(): void
    {
        $this->page('account/support', 'Help & support', 'support');
    }
}
