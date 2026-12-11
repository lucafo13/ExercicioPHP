<?php
    namespace App\models\payment;
    use App\models\abstract\Payment;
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