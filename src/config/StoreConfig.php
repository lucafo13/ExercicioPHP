<?php
    namespace app\config;
    class StoreConfig{
        private const STORE_NAME = "Resenha no clubex";
        private const CURRENCY = "R$";
        private const MAX_DISCOUNT = 50;

        public static function formatPrice(float $price):string{
            return self::CURRENCY . number_format($price, 2, ",", ".");
        }
    }


?>