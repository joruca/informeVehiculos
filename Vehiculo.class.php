
<?php
    class Vehiculo
    {
        // Constructor
        public function __construct(int $p_idVehiculo = 0,
                                    string $p_fabricante = "",
                                    string $p_modelo = "",
                                    string $p_color = "",
                                    float $p_precio = 0)
        {
            $this->idVehiculo = $p_idVehiculo;
            $this->fabricante = $p_fabricante;
            $this->modelo = $p_modelo;
            $this->color = $p_color;
            $this->precio = $p_precio;
        }

        // Campos
        public int $idVehiculo;
        public string $fabricante;
        public string $modelo;
        public string $color;
        public float $precio;
    }
?>
