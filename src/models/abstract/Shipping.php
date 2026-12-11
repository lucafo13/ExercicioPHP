<?php
    namespace App\models\abstract;

    abstract class Shipping{
        public function __construct(protected float $distance){}

        abstract function calculate();
    }


?>