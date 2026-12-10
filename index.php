<?php
    require "vendor/autoload.php";
    require_once "src/models/Product.php";
    session_start();

    $produtos = $_SESSION["produto"] ?? [];
    
    require "src/views/Products.php";
?>