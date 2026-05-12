<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class Automovil {
        public $modelo;
        public $marca;

        public function __construct($modelo, $marca) {
            $this->modelo = $modelo;
            $this->marca = $marca;
        }

        public function imprimir() {
            echo "<p> Hola! soy un $this->marca modelo $this->modelo </p>";
        }
    }
    $a = new Automovil("Jetta", "Volkswagen");
    $b = new Automovil("Mustang", "Ford");

    $a->imprimir();
    $b->imprimir();
    ?>


    
</body>
</html>