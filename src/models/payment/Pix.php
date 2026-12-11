<?php

    require __DIR__ . "/../abstract/Payment.php";

    class Pix extends Payment{
        public function pay(float $valor){
            return "Valor de $valor pago no pix";
        }
    }



?>