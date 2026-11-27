<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class TransferController extends Controller
{
    public function index(): void
    {
        $this->page('transfers/index', 'Send money', 'transfer');
    }

    public function banks(): void
    {
        $this->page('transfers/banks', 'Choose bank', 'banks');
    }

    public function recipient(): void
    {
        $this->page('transfers/recipient', 'Recipient details', 'recipient');
    }

    public function confirmation(): void
    {
        $this->page('transfers/confirmation', 'Review transfer', 'confirm');
    }

    public function payment(): void
    {
        $this->render('transfers/payment');
    }

    public function pin(): void
    {
        $this->render('transfers/pin');
    }

    public function success(): void
    {
        $this->render('transfers/success');
    }
}
