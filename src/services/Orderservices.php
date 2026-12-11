<?php

    use App\models\Interfaces\LoggerInterface;
    class Orderservices{
        public function __construct(protected LoggerInterface $log){}
        public function createOrder():string{
            return "Order {$this->log->log()} was created with sucess!";
        }
    }

?>