<?php
    namespace App\models\Log;
use App\models\Interfaces\LoggerInterface;
    class DatabaseLogger implements LoggerInterface{
        public function Log():string{
            return "DAtabaselogging...";
        }
    }

?>