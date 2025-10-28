<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Jugador.php';

use Philo\Blade\Blade;

// Configuración de rutas para Blade
$views = __DIR__ . '/../views';
$cache = __DIR__ . '/../cache';
$blade = new Blade($views, $cache);

// Instanciamos el modelo
$jugador = new Jugador();
$lista = $jugador->getTodos(); // obtenemos todos los jugadores

// Renderizamos la vista y le pasamos la lista
echo $blade->view()->make('vjugadores', ['jugadores' => $lista])->render();
