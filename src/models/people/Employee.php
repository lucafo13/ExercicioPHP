<?php

    require __DIR__ . "/../Person.php";

    class Employee extends Person{
        public function __construct(
            string $name,
            string $email, 
            protected float $salary
        ){}
        public function getSalary():float{
            return $this->salary;
        }
    }

?>