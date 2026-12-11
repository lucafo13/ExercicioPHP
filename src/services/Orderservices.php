<?php

    require __DIR__ . "/../models/Interfaces/LoggerInterface.php";

    class Orderservices{
        public function __construct(protected LoggerInterface $log){}
        public function createOrder():string{
            return "Order {$this->log} was created with sucess!";
        }
    }

?>