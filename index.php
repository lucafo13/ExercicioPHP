<?php

    class Product{

        public function __construct(private string $name,
        private float $price,
        private string $description,
        private int $stock){}

        public function SetPrice(float $pr){
            if($pr <= 0){
                throw new Error("The new price must be more than zero");
            }

            $this->price = $pr;

        }

        public function GetPrice(){
            return $this->price;
        }

        public function getDetails(){
            return "nome: $this->name , Preço: $this->price , Descrição: $this->description , Estoque: $this->stock";
        }

        public function ApplyDiscount(float $percentage){
            $desconto = ($this->price * $percentage) / 100;
            if(($this->price - $desconto) <= 0){
                throw new Error("The discount result must be more than 0");
            }
            $this->price = $this->price - $desconto;
        }

        public function IsAvaible(){
            if($this->stock > 0){
                return true;
            } else {
                return false;
            }
        }
    }




?>