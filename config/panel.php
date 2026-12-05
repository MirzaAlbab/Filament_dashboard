<?php

return [
    // Empty by default: explicitly provision approved admin emails in deployment configuration.
    'admin_emails' => array_values(array_filter(array_map(
        static fn (string $email): string => strtolower(trim($email)),
        explode(',', (string) env('PANEL_ADMIN_EMAILS', '')),
    ))),
];
