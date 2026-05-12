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

        public static function obtenerMarca($marca)
        {
            return $marca;
        }
    }
    $a = new Automovil();
    $a->marca = "Volkswagen";
    echo Automovil::obtenerMarca($a->marca);
    ?>

</body>

</html>