<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    class Automovil
    {
        public $marca;
        public $modelo;

        public function imprimir()
        {
            echo "<p> Hola! soy un $this->marca modelo $this->modelo </p>";
        }
    }
    $a = new Automovil();
    $a->marca = "Volkswagen";
    $a->modelo = "Jetta";
    $a->imprimir();
    ?>

</body>

</html>