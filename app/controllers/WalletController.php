<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class WalletController extends Controller
{
    public function fund(): void
    {
        $this->page('wallet/fund', 'Add money', 'transfer');
    }

    public function withdraw(): void
    {
        $this->page('wallet/withdraw', 'Withdraw', 'transfer');
    }
}
