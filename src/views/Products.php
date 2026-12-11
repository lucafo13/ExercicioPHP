<?php
    require __DIR__ . "/../../vendor/autoload.php";
    function disc(mixed $obj){
        return $obj->calculateDiscount();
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
            </div>
            
            <?php  endforeach;?>
    </div>
    <br>
  <a href="src/views/create-prodct.php">
    <button>Cadastrar</button>
  </a>
        </body>
</html>