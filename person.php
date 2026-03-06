<?php

class Person{

    public $firstName;
    public $lastName;

    function __construct($firstName,$lastName){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    function sayHello(){
        return "Hello Friend, my name is $this->firstName $this->lastName.";
    }

    function sayGoodbye(){
        return "Goodbye Friend from $this->firstName.";
    }

}

?>