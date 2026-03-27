<?php

declare(strict_types=1);

namespace App\Core;

class RoleMiddleware
{
    public function __construct(private readonly array $roles)
    {
    }

    public function handle(): void
    {
        $user = auth();
        if (!$user || !in_array($user['role'], $this->roles, true)) {
            http_response_code(403);
            exit('Acces refuse');
        }
    }
}
