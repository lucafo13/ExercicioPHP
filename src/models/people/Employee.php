<?php
    namespace App\models\people;
    use App\models\Person;
    class Employee extends Person{
        public function __construct(
            string $name,
            string $email, 
            protected float $salary
        ){}
        public function getSalary():float{
            return $this->salary;
        }
        public function setSalary(float $newS){
            if($newS <= 0){
                throw new \Exception("The new salary must be more than zero");
                
            }
            $this->salary = $newS;
        }

    }

?>