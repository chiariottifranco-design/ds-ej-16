<?php

class Actor{
    public $Nombre;
    public $Apellido;
    public $Edad;
 
    public function MostrarActor(){
        echo 'Nombre: ' . $this->Nombre . '<br>';
        echo 'Apellido: ' . $this->Apellido . '<br>';
        echo 'Edad: ' . $this->Edad . '<br>';
       

    }
}