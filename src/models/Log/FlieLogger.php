<?php

    require __DIR__ . "/../Interfaces/LoggerInterface.php";

    class FlieLogger implements LoggerInterface{
        public function Log():string{
            return "FileLogging...";
        }
    }
?>