<?php

declare(strict_types=1);

function redirect_to(string $path): never
{
    header("Location: {$path}");
    exit;
}

function json_success(array $data = [], string $message = 'Request completed.'): never
{
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $data, 'message' => $message]);
    exit;
}

function json_error(string $code, string $message, int $status = 400): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => ['code' => $code, 'message' => $message]]);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

