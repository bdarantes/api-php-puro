<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$request = new Request($_SERVER, $_GET, $_POST);

$router = new Router();

$router->get('/users', 'App\\Controllers\\UserController@index');
$router->get('/users/{id}', 'App\\Controllers\\UserController@show');
$router->post('/users', 'App\\Controllers\\UserController@store');
$router->put('/users/{id}', 'App\\Controllers\\UserController@update');
$router->delete('/users/{id}', 'App\\Controllers\\UserController@destroy');

$router->post('/login', 'App\\Controllers\\UserController@login');

$response= $router->dispatch($request);
$response->send();