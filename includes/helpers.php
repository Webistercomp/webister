<?php

declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function whatsapp_link(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return 'https://wa.me/' . $digits;
}

function project_link_label(string $label): string
{
    return match ($label) {
        'Live', '↗ Live' => 'Lihat',
        default => $label,
    };
}
