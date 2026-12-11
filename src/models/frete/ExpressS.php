<?php

    use app\models\abstract\Shipping;
    class ExpressS extends Shipping{
        public function calculate(){
            return 25 + ($this->distance * 1.2);
        }
    }

?>