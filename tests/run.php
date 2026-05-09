<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Support/autoload.php';
require_once __DIR__ . '/OrderServiceTest.php';
require_once __DIR__ . '/SeedPasswordTest.php';
require_once __DIR__ . '/MenuImageUploadServiceTest.php';
require_once __DIR__ . '/CsrfTest.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$tests = [
    'testRejectsEmptyOrders',
    'testRejectsUnavailableItems',
    'testCreatesOrderWithServerCalculatedTotals',
    'testSeedAdminPasswordMatchesDocumentation',
    'testMenuImageUploadStoresValidPng',
    'testMenuImageUploadRejectsInvalidFileType',
    'testCsrfTokenValidatesCurrentSessionToken',
];

$passed = 0;

foreach ($tests as $test) {
    $test();
    $passed++;
    echo "PASS {$test}" . PHP_EOL;
}

echo "{$passed}/" . count($tests) . " tests passed." . PHP_EOL;
