<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testar 3</title>
</head>
<body>
<?php
const NOME_CURSO = 'TGPSI';
define  ('IVA',0.23);

$preco = 100;
$total = $preco * (1 + IVA);

echo var_dump(NOME_CURSO);

echo var_dump(IVA);

echo var_dump($preco);

echo var_dump($total);

echo NOME_CURSO . '<br>';
echo 'Total: ' . number_format(
    $total, 2, ',', ''
    ) . '€';
?>    
</body>
</html>