<?php
    require_once "vendor/autoload.php";
    require_once "src/models/Product.php";
    require_once "src/models/cart.php";
    session_start();

    $produtos = $_SESSION["produto"] ?? [];
    
    require "src/views/Products.php";
?>