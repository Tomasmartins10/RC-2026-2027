<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testar 2</title>
</head>
<body>
<h1> <?php echo'Olá,turma!';?></h1>
    <p>
        Hoje é <?php echo date('d/m/y'); ?>.
    </p>

  <p>
 <?php
date_default_timezone_set('Europe/Lisbon');


echo date('H'). " horas , " . date('i') . " minutos e " . date('s') . " segundos";
   ?>    
</body>
</html>