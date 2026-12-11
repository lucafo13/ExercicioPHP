<?php   
    namespace App\models\frete;

    use App\models\abstract\Shipping;
    class StandartS extends Shipping{
        public function calculate(){
            return 10 + ($this->distance * 0.5);
        }
    }


?>