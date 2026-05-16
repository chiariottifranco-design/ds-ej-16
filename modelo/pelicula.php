<?php

class Pelicula{
    public $Nombre;
    public $Genero;
    public $Duracion;


    public function MostrarPelicula(){
        echo 'Nombre: ' . $this->Nombre . '<br>';
        echo 'Genero: ' . $this->Genero . '<br>';
        echo 'Duracion: ' . $this->Duracion . '<br>';
       

    }
}