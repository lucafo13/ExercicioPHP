<?php
    namespace app\models;
    class Person{
        public function __construct( protected string $name, protected string $email)
        {
        }
        public function getInfo():mixed{
            return "name: $this->name , email: $this->email";
        }
    }


?>