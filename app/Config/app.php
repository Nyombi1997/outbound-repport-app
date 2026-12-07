<?php

return [
    'name' => 'Outbound Reporting',
    'base_url' => rtrim(getenv('APP_BASE_PATH') ?: '', '/'),
    'public_url' => rtrim(getenv('APP_URL') ?: '', '/'),
    'timezone' => 'Africa/Kinshasa',
    'welcome_subject' => 'Bienvenue sur la plateforme de reporting',
];
