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

        public function __construct($marca, $modelo)
        {
            $this->marca = $marca;
            $this->modelo = $modelo;
        }

        public function imprimir()
        {
            echo "<p> Hola! soy un $this->marca modelo $this->modelo </p>";
        }
    }
    class camion extends Automovil 
    {
        public $ejes;
        public function imprimir()
        {
            echo "<p>Hola, soy un camion de $this->ejes ejes, marca $this->marca</p>";
        }
    }
    $c = new camion("mercedes benz", "");
    $c->ejes = 4;
    $c->imprimir();
    ?>

</body>

</html>