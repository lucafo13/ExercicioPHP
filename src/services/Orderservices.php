<?php
    namespace App\services;
    use App\models\Interfaces\LoggerInterface;
    class Orderservices{
        public function __construct(protected LoggerInterface $log){}
        public function createOrder():string{
            return "Order {$this->log->Log()} was created with sucess!";
        }
    }

?>