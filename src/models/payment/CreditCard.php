<?php

    require __DIR__ . "/../abstract/Payment.php";

    class CreditCard extends Payment{
        public function __construct(float $amount, private int $num){
            parent::__construct($amount);
        }

        public function pay(float $valor)
        {
            
            return "Valor de $valor pago no cartão numero {$this->num}";
        }
    }

?>