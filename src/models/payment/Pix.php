<?php
    namespace App\models\payment;
    use App\models\abstract\Payment;
    

    class Pix extends Payment{
        public function pay(float $valor){
            return "Valor de $valor pago no pix";
        }
    }



?>