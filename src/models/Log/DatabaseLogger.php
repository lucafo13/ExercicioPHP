<?php

    require __DIR__ . "/../Interfaces/LoggerInterface.php";

    class DatabaseLogger implements LoggerInterface{
        public function Log():string{
            return "DAtabaselogging...";
        }
    }

?>