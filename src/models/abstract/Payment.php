<?php
    namespace app\models\abstract;
    abstract class Payment{
        public function __construct(protected float $amount)
        {
        }

        abstract function pay(float $valor);
    }

?>