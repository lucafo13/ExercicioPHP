<?php

use app\models\Interfaces\LoggerInterface;
    class DatabaseLogger implements LoggerInterface{
        public function Log():string{
            return "DAtabaselogging...";
        }
    }

?>