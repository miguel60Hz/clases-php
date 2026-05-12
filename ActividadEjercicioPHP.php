<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

class DadoPoker {
    private static array $figuras = ["As", "K", "Q", "J", "7", "8"];
    private static int $tiradasTotales = 0;
    private static int $cubiletesLanzados = 0;
    private string $ultimaFigura;

    public function __construct() {
        $this->ultimaFigura = "-";
    }

    public function tira(): void {
        $this->ultimaFigura = self::$figuras[array_rand(self::$figuras)];
        self::$tiradasTotales++;
    }

    public function nombreFigura(): string {
        return $this->ultimaFigura;
    }

    public static function incrementarCubiletes(): void {
        self::$cubiletesLanzados++;
    }

    public static function getTiradasTotales(): int {
        return self::$tiradasTotales;
    }

    public static function getCubiletesLanzados(): int {
        return self::$cubiletesLanzados;
    }
}
DadoPoker::incrementarCubiletes();

$cubilete = [];
for ($i = 0; $i < 5; $i++) {
    $nuevoDado = new DadoPoker();
    $nuevoDado->tira();
    $cubilete[] = $nuevoDado;
}
echo "Tiradas totales: " . DadoPoker::getTiradasTotales() . " | ";
echo "Cubiletes lanzados: " . DadoPoker::getCubiletesLanzados() . "\n";

foreach ($cubilete as $index => $dado) {
    echo "[ DADO " . ($index + 1) . " ]\n";
    echo "    " . $dado->nombreFigura() . "\n";
}
?>
    
</body>
</html>