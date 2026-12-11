<?php
    require_once __DIR__ .  "/vendor/autoload.php";

    session_start();

    $produtos = $_SESSION["produto"] ?? [];
    
    require __DIR__ .  "/src/views/Products.php";
?>