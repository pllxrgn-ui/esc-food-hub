<?php

declare(strict_types=1);

use App\Services\MenuImageUploadService;

function testMenuImageUploadStoresValidPng(): void
{
    $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'esc-food-hub-upload-test-' . random_int(1000, 9999);
    $tmpFile = tempnam(sys_get_temp_dir(), 'menu-img-');
    file_put_contents($tmpFile, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='));

    $service = new MenuImageUploadService($root);
    $path = $service->store([
        'name' => 'burger.png',
        'type' => 'image/png',
        'tmp_name' => $tmpFile,
        'error' => UPLOAD_ERR_OK,
        'size' => filesize($tmpFile),
    ], 'Burger Deluxe');

    assertTrue(str_starts_with($path, '/assets/uploads/menu/burger-deluxe-'), 'Uploaded image should use a public menu upload path.');
    assertTrue(is_file($root . $path), 'Uploaded image file should exist in the public directory.');
}

function testMenuImageUploadRejectsInvalidFileType(): void
{
    $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'esc-food-hub-upload-test-' . random_int(1000, 9999);
    $tmpFile = tempnam(sys_get_temp_dir(), 'menu-img-');
    file_put_contents($tmpFile, 'not an image');

    $service = new MenuImageUploadService($root);

    try {
        $service->store([
            'name' => 'notes.txt',
            'type' => 'text/plain',
            'tmp_name' => $tmpFile,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($tmpFile),
        ], 'Notes');
    } catch (InvalidArgumentException $exception) {
        assertSameValue('Menu image must be a JPG, PNG, or WebP file.', $exception->getMessage(), 'Invalid upload should be rejected.');
        return;
    }

    throw new RuntimeException('Expected invalid file type exception.');
}

