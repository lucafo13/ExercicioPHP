<?php
    namespace App\views;
    require __DIR__ . "/../../vendor/autoload.php";
    use App\models\Cart;
    use App\models\Product;    
    session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../styles/app.css">
</head>
<body>
    <h1>seu carrinho</h1>
    <br>
     <?php if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"]->showSmt())): ?>
        <p>Carrinho vazio</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($_SESSION["cart"]->showSmt() as $pr): ?>
                <div class="card">
                    <h2>Nome: <?= htmlspecialchars($pr->GetName()) ?></h2>
                    <br>
                    <p>Preço: R$ <?= number_format($pr->GetPrice(), 2, ',', '.') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <br>
    <a href="../../index.php">
        <button>Voltar</button>
    </a>
</body>
</html>