<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $user = $userId > 0 ? \App\Models\User::findById($userId) : null;

        $this->page('dashboard/index', 'Overview', 'home', ['user' => $user]);
    }

    public function transactions(): void
    {
        $this->page('dashboard/transactions', 'Transactions', 'history');
    }

    public function transaction(): void
    {
        $this->page('dashboard/transaction', 'Transaction details', 'transaction');
    }

    public function beneficiaries(): void
    {
        $this->page('dashboard/beneficiaries', 'Beneficiaries', 'beneficiaries');
    }

    public function notifications(): void
    {
        $this->page('dashboard/notifications', 'Notifications', 'notifications');
    }
}
