<?php
    namespace App\views;
    require __DIR__ . "/../../vendor/autoload.php";
    
    use App\models\Product;
session_start();
    if(!isset($_SESSION["produto"])){
        $_SESSION["produto"] = [];
    }
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        if(empty( $_POST["nome"]) || empty($_POST["preco"]) || !is_numeric($_POST["preco"]) || empty($_POST["estoque"]) || empty($_POST["descricao"]) || !is_numeric($_POST["estoque"]) || $_POST["preco"] <= 0 || $_POST["estoque"] <= 0){
            $_SESSION["flash"] = "Preencha corretamente";
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;            
        }
        $_SESSION["produto"][] = new Product(($_POST["nome"]), ((float)$_POST["preco"]), ($_POST["descricao"]), ((int)$_POST["estoque"]));
        header("Location: ../../index.php");
        exit;
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="src/styles/app.css">
</head>
<body>
    <h1>
        formulario para produto
    </h1>
    <form method="post">
        <label for="">Nome: </label>
        <br>
        <input type="text" name="nome" id="">
        <br>
        <label for="">preço</label>
        <br>
        <input type="number" name="preco" id="">
        <br>
        <label for="">Estoque</label>
        <br>
        <input type="number" name="estoque" id="">
        <br>
        <label for="">Descrição</label>
        <br>
        <input type="text" name="descricao">
        <br>
        <button type="submit">enviar</button>
        <br>
        
    </form>
    <?php
        if(isset($_SESSION["flash"])){
            echo $_SESSION["flash"];
            unset($_SESSION["flash"]);
        }
    ?>
</body>
</html>