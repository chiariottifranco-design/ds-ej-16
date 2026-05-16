<?php

require_once 'modelo/pelicula.php';

$p = new Pelicula();

$p->Nombre = 'La Mascara';
$p->Genero = 'Comedia';
$p->Duracion= '120min';


$p->MostrarPelicula();

require_once 'modelo/actor.php';

$a = new Actor();

$a->Nombre = 'Jim';
$a->Apellido = 'Carrey';
$a->Edad= '70';


$a->MostrarActor();