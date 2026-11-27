<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AccountController extends Controller
{
    public function profile(): void
    {
        $this->page('account/profile', 'My profile', 'profile');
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
