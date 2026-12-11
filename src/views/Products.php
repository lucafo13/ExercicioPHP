<?php
    require_once __DIR__ . "/../models/Product.php";
    require_once __DIR__ . "/../../vendor/autoload.php";
    require_once __DIR__ . "/../models/cart.php";
    if(!isset($_SESSION["cart"])){
        $_SESSION["cart"] = new Cart();
    }
    function disc(mixed $obj){
        return $obj->calculateDiscount();
    }
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $obj_name = $_POST["name_pr"];
        foreach ($produtos as $pr){
            if($pr->GetName() === $obj_name){
                $_SESSION["cart"]->getSmt($pr);
                $_SESSION["flash"] = "Produto adcionado ao carrinho";
                break;
            }
        }
        header("Location: " . $_SERVER["PHP_SELF"]);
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
    <h1>Produtos: </h1>
    <br>
    <br>
    <?php
        if(isset($_SESSION["flash"])){
            echo $_SESSION["flash"];
            unset($_SESSION["flash"]);
        }
    ?>
    <br>
    <div class="cards">

        <?php foreach ($produtos as $pr): ?>
            <div class="card">
                <h2>nome: <?= htmlspecialchars($pr->GetName()) ?></h2>
                <br>
                <p>preço: <?= htmlspecialchars((string) $pr->GetPrice()) ?></p>
                <br>
                <p>estoque: <?= htmlspecialchars($pr->GetStock()) ?></p>
                <br>
                <details>
                    <summary>Descrição</summary>
                    <br>
                    <p><?= htmlspecialchars($pr->getDescription()) ?></p>
                </details>
                <br>
                <form action="" method="post">
                    <input type="hidden" name="name_pr" value="<?= htmlspecialchars($pr->GetName()) ?>">
                    <button type="submit">comprar</button>
                </form>
            </div>
            
            <?php  endforeach;?>
    </div>
    <br>
  <a href="src/views/create-prodct.php">
    <button>Cadastrar</button>
  </a>
  <br>
  <a href="src/views/Cart.php">
    <button>abrir carrinho</button>
  </a>
        </body>
</html>