<?php
use app\models\Interfaces\Discountable;
    require __DIR__ .  "/../../vendor/autoload.php";
    require __DIR__ . "/Interfaces/Discountable.php";
       class ProductPremium implements Discountable{
        
        public function __construct(private string $name,
        private float $price,
        private string $description,
        private int $stock){}

        public function SetPrice(float $pr){
            if($pr <= 0){
                throw new Exception("The new price must be more than zero");
            }

            $this->price = $pr;

        }
        public function GetName():string{
            return $this->name;
        }
        public function SetName(string $newN):void{
            if(empty($newN)){
                throw new Exception("The new name must be smt");
                
            }
            $this->name = $newN;
        }
        public function getDescription():string{
            return $this->description;
        }
        public function SetDescription(string $newD):void{
            if(empty($newD)){
                throw new Exception("The new description must be smt bro lock in");
                
            }
            $this->description = $newD;
        }

        public function GetPrice(){
            return $this->price;
        }
        public function SetStock(int $newS){
            if($newS <= 0){
                throw new Exception("The stock of the product must be more than 0.");
                
            }
            $this->stock = $newS;
        }
        public function GetStock(): int{
            return $this->stock;
        }
        public function getDetails(){
            return "nome: $this->name , Preço: $this->price , Descrição: $this->description , Estoque: $this->stock";
        }

        public function ApplyDiscount(float $percentage){
            $desconto = ($this->price * $percentage) / 100;
            if(($this->price - $desconto) <= 0){
                throw new Exception("The discount result must be more than 0");
            }
            $this->price = $this->price - $desconto;
        }
        public function calculateDiscount():float{
            $dis = 0.1;
            return $this->price - ($this->price * $dis); 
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