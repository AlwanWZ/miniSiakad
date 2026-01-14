<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::create('/api/calendar/events', 'POST', [], [], [], [
        'HTTP_CONTENT_TYPE' => 'application/json',
        'HTTP_X_CSRF_TOKEN' => csrf_token(),
    ], json_encode([
        'title' => 'Test Event',
        'date' => '2026-01-05',
        'color' => '#3b82f6'
    ]))
);

echo $response->getContent();
