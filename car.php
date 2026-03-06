<?php

class Car{

    public $name;
    public $brand;

    function __construct($name,$brand){
        $this->name = $name;
        $this->brand = $brand;
    }

    function startEngine(){
        return "The engine of $this->name is started.";
    }

    function stopEngine(){
        return "The engine of $this->name is stopped.";
    }

}

?>