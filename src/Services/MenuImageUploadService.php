<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

final class MenuImageUploadService
{
    private const MAX_BYTES = 3_145_728;
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct(private string $publicRoot)
    {
    }

    public function store(?array $file, string $menuItemName): ?string
    {
        if ($file === null || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Menu image upload failed. Please choose another image.');
        }

        if ((int) ($file['size'] ?? 0) <= 0 || (int) $file['size'] > self::MAX_BYTES) {
            throw new InvalidArgumentException('Menu image must be 3 MB or smaller.');
        }

        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new InvalidArgumentException('Menu image must be a JPG, PNG, or WebP file.');
        }

        $mimeType = $this->detectMimeType((string) $file['tmp_name']);

        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            throw new InvalidArgumentException('Menu image must be a JPG, PNG, or WebP file.');
        }

        $uploadDir = rtrim($this->publicRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'menu';

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new InvalidArgumentException('Menu image upload folder could not be created.');
        }

        $filename = $this->slugify($menuItemName) . '-' . date('YmdHis') . '-' . random_int(1000, 9999) . '.' . $extension;
        $target = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        if (!$this->moveUploadedFile((string) $file['tmp_name'], $target)) {
            throw new InvalidArgumentException('Menu image could not be saved.');
        }

        return '/assets/uploads/menu/' . $filename;
    }

    private function detectMimeType(string $tmpName): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            return '';
        }

        $mimeType = finfo_file($finfo, $tmpName) ?: '';
        finfo_close($finfo);

        return $mimeType;
    }

    private function moveUploadedFile(string $source, string $target): bool
    {
        if (is_uploaded_file($source)) {
            return move_uploaded_file($source, $target);
        }

        return rename($source, $target);
    }

    private function slugify(string $value): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $value) ?? '', '-'));

        return $slug === '' ? 'menu-item' : $slug;
    }
}

