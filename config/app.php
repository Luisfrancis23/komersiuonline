<?php

if (!defined('APP_ROOT')) {
    define('APP_ROOT', str_replace('\\', '/', realpath(dirname(__DIR__))));
}

if (!isset($_SERVER['DOCUMENT_ROOT']) || $_SERVER['DOCUMENT_ROOT'] === '') {
    $documentRoot = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
    $documentRoot = dirname(dirname($documentRoot));
} else {
    $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
}

$baseUrl = str_replace($documentRoot, '', APP_ROOT);
$baseUrl = str_replace('\\', '/', $baseUrl);
$baseUrl = rtrim($baseUrl, '/');
if ($baseUrl === '') {
    $baseUrl = '';
}

define('BASE_URL', $baseUrl);
