<?php

    require __DIR__ . "/../abstract/Shipping.php";

    class StandartS extends Shipping{
        public function calculate(){
            return 10 + ($this->distance * 0.5);
        }
    }


?>