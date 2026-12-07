<?php

return [
    'from_name' => getenv('SMTP_FROM_NAME') ?: config('app.name'),
    'from_email' => getenv('SMTP_FROM_EMAIL') ?: '',
    'host' => getenv('SMTP_HOST') ?: '',
    'username' => getenv('SMTP_USER') ?: '',
    'password' => getenv('SMTP_PASSWORD') ?: '',
    'port' => (int) (getenv('SMTP_PORT') ?: 587),
];
