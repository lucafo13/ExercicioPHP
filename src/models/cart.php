<?php

    namespace App\models;
    use App\models\Product;
class Cart{
        protected array $products = [];

        public function getSmt(Product $product){
            if(!isset($product)){
                throw new \Exception("The product must be smt");
            
            }
           array_push($this->products, $product); 

        }
        public function showSmt():array{
            return $this->products;
        }
        public function remSmt(string $name):void{
            if(empty($name)){
                throw new \Exception("What are u trying to remove gng?");
                
            }
            $this->products = array_filter($this->products, function(Product $prod) use ($name){
                return $prod->GetName() !== $name;
            });
            $this->products = array_values($this->products);
        }

    }

?>