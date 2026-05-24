<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат POST</title>

    <style>
        body{
            font-family: Arial;
            padding: 30px;
        }

        .result{
            border: 1px solid #ccc;
            padding: 20px;
            width: 300px;
        }
    </style>
</head>

<body>

<?php

// Отримуємо дані з форми
$c = $_POST["c"];
$d = $_POST["d"];

// Обчислення
$sum = $c + $d;
$multiply = $c * $d;
$minus = $c - $d;
$divide = $c / $d;

?>

<div class="result">

    <h2>Результати:</h2>

    <p>Сума: <?php echo $sum; ?></p>

    <p>Добуток: <?php echo $multiply; ?></p>

    <p>Різниця: <?php echo $minus; ?></p>

    <p>Частка: <?php echo $divide; ?></p>

</div>

</body>
</html>