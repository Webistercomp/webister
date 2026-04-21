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

function current_locale(): string
{
    static $locale;

    if (is_string($locale)) {
        return $locale;
    }

    $candidate = $_GET['lang'] ?? 'id';
    $locale = in_array($candidate, ['id', 'en'], true) ? $candidate : 'id';

    return $locale;
}

function localized_href(string $target = '', ?string $locale = null): string
{
    $locale ??= current_locale();

    if (
        str_starts_with($target, 'http://')
        || str_starts_with($target, 'https://')
        || str_starts_with($target, 'mailto:')
        || str_starts_with($target, 'tel:')
    ) {
        return $target;
    }

    $anchor = '';
    if (($hashPosition = strpos($target, '#')) !== false) {
        $anchor = substr($target, $hashPosition);
        $target = substr($target, 0, $hashPosition);
    }

    $path = $target === '' ? 'index.php' : $target;
    $separator = str_contains($path, '?') ? '&' : '?';

    return $path . $separator . 'lang=' . rawurlencode($locale) . $anchor;
}

function localized_field(array $item, string $key, ?string $locale = null): string
{
    $locale ??= current_locale();

    if ($locale !== 'id') {
        $localizedKey = $key . '_' . $locale;
        $localizedValue = $item[$localizedKey] ?? null;

        if (is_string($localizedValue) && $localizedValue !== '') {
            return $localizedValue;
        }
    }

    $value = $item[$key] ?? '';

    return is_string($value) ? $value : '';
}

function project_link_label(string $label, ?string $locale = null): string
{
    $locale ??= current_locale();

    return match ($label) {
        'Live', '↗ Live', 'Lihat' => $locale === 'en' ? 'View' : 'Lihat',
        default => $label,
    };
}

function project_category_label(string $label, ?string $locale = null): string
{
    $locale ??= current_locale();

    if ($locale === 'id') {
        return $label;
    }

    return match ($label) {
        'Aplikasi Web' => 'Web Application',
        'Landing Page' => 'Landing Page',
        'CMS' => 'CMS',
        default => $label,
    };
}

function project_difficulty_label(string $label, ?string $locale = null): string
{
    $locale ??= current_locale();

    if ($locale === 'id') {
        return $label;
    }

    return match ($label) {
        'Mudah' => 'Easy',
        'Menengah' => 'Intermediate',
        'Sulit' => 'Advanced',
        'Expert' => 'Expert',
        default => $label,
    };
}

function form_value(array $source, string $key): string
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}
