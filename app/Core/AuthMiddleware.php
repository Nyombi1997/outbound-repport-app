<?php

declare(strict_types=1);

namespace App\Core;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!auth()) {
            header('Location: ' . url('/login'));
            exit;
        }
    }
}
