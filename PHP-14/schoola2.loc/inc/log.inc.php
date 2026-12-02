<?php
$dt = time();
$page = $_SERVER['REQUEST_URI'] ?? '/';
$ref = $_SERVER['HTTP_REFERER'] ?? '-';
$page = str_replace(["\r", "\n", '|'], [' ', ' ', '/'], $page);
$ref = str_replace(["\r", "\n", '|'], [' ', ' ', '/'], $ref);
$path = $dt . '|' . $page . '|' . $ref . PHP_EOL;
$logFile = __DIR__ . '/../log/' . PATH_LOG;
file_put_contents($logFile, $path, FILE_APPEND | LOCK_EX);
