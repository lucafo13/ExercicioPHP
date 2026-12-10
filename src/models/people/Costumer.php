<?php

    require __DIR__ . "/../Person.php";
    require_once __DIR__ . "/../../models/Product.php";
    class Costumer extends Person{
        protected array $stuff = [];
        public function buy(Product $product): string{
            array_push($this->stuff, $product);
            return "$this->name bought {$product->GetName()} for {$product->GetPrice()}";
        }
        public function getStuff(): array{
            return $this->stuff;
        }
    }
?>