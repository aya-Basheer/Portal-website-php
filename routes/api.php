<?php
use App\Core\Router;
use App\Controllers\HealthController;
use App\Controllers\EventController;
use App\Controllers\SpeakerController;


use App\Controllers\EventSpeakerController;
use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
/** @var Router $router */
$router->add('GET', '/api/v1/health', fn()=> (new HealthController())->index());

$router->add('GET', '/api/v1/events', fn()=> (new EventController())->index());
$router->add('GET', '/api/v1/events/{id}', fn($params)=> (new EventController())->show($params));
$router->add('POST', '/api/v1/events', fn()=> (new EventController())->create(json_decode(file_get_contents('php://input'), true)));
$router->add('PUT', '/api/v1/events/{id}', fn($params)=> (new EventController())->update($params, json_decode(file_get_contents('php://input'), true)));
$router->add('DELETE', '/api/v1/events/{id}', fn($params)=> (new EventController())->delete($params));

$router->add('GET', '/api/v1/speakers', fn()=> (new SpeakerController())->index());
$router->add('POST', '/api/v1/speakers', fn()=> (new SpeakerController())->create(json_decode(file_get_contents('php://input'), true)));
$router->add('DELETE', '/api/v1/speakers/{id}', fn($params)=> (new SpeakerController())->delete($params));


$router->add('GET', '/api/v1/events/{id}/speakers', fn($params)=> (new EventSpeakerController())->index($params));
$router->add('POST', '/api/v1/events/{id}/speakers', fn($params)=> (new EventSpeakerController())->attach($params, json_decode(file_get_contents('php://input'), true)));
$router->add('DELETE', '/api/v1/events/{id}/speakers/{speaker_id}', fn($params)=> (new EventSpeakerController())->detach($params));


$router->get('/api/v1/events/(\d+)/details', function($id) {
    $ctrl = new \App\Controllers\EventController();
    $ctrl->details($id);
});

// Register
$router->add('POST', '/api/v1/register', fn() => 
    (new AuthController())->register(json_decode(file_get_contents('php://input'), true) ?? [])
);

// Login
$router->add('POST', '/api/v1/login', fn() => 
    (new AuthController())->login(json_decode(file_get_contents('php://input'), true) ?? [])
);

// Logout
$router->add('POST', '/api/v1/logout', fn() => 
    (new AuthController())->logout()
);

// Current User
$router->add('GET', '/api/v1/me', fn() => 
    (new AuthController())->me()
);