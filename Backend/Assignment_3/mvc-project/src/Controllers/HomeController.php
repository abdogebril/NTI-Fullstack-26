<?php

namespace Abdullah\Mvc\Controllers;

use Abdullah\Mvc\View;

class HomeController
{
    public function index(): void
    {
        View::render('home.php', [
            'customerName' => $_SESSION['customer_name'] ?? 'Guest',
        ]);
    }
}
