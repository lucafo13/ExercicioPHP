<?php

    require __DIR__ . "/../abstract/Shipping.php";

    class ExpressS extends Shipping{
        public function calculate(){
            return 25 + ($this->distance * 1.2);
        }
    }

?>