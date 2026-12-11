<?php
    use App\models\Interfaces\LoggerInterface;
    class FlieLogger implements LoggerInterface{
        public function Log():string{
            return "FileLogging...";
        }
    }

?>