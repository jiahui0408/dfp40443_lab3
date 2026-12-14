<<<<<<< HEAD
<?php
namespace Dfp40443;

use RuntimeException;

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function alert(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}

function load_users(string $file): array
{
    if (!is_file($file)) {
        throw new RuntimeException("Fail pengguna tiada: $file");
    }
    return require $file;
=======
<?php
namespace Dfp40443;

use RuntimeException;

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function alert(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}

function load_users(string $file): array
{
    if (!is_file($file)) {
        throw new RuntimeException("Fail pengguna tiada: $file");
    }
    return require $file;
>>>>>>> 3a619cfda06ef658c85322d489a71357d668a767
}