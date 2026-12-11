<?php
    require_once "vendor/autoload.php";
    
    session_start();

    $produtos = $_SESSION["produto"] ?? [];
    
    require "src/views/Products.php";
?>