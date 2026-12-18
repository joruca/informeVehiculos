
<?php
    
    /* include __DIR__ . "/Vehiculo.class.php";

    try
    {
        // Conexion a la base de datos
        $user = "root";
        $pass = "";
        $db = "informevehiculos";

        $cadenaConexion = "mysql:host=localhost;dbname={$db};charset=utf8mb4";

        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        $conexion = new PDO($cadenaConexion, $user, $pass, $opciones);

        echo "Conexion correcta con la base de datos";
    }
    catch(PDOException $p_error)
    {
        echo $p_error->getMessage();
    }
    */

    include __DIR__ . "/Vehiculo.class.php"; // Incluimos el archivo que contiene la clase Vehiculo

    // Iniciamos el bloque para controlar posibles errores
    try
    {
        // Conexion
        $user = "root";// Definimos el usuario de MySQL
        $pass = "";// Definimos la contraseña de MySQL
        $db = "informevehiculos";// Indicamos el nombre de nuestra base de datos

        // Construimos la cadena de conexión con MySQL
        $cadenaConexion = "mysql:host=localhost;dbname={$db};charset=utf8mb4";

        // Configuramos las opciones de conexión
        $opciones = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

        // Creamos la conexión mediante PDO
        $conexion = new PDO($cadenaConexion, $user, $pass, $opciones);

        // Enlazamos la hoja de estilos CSS
        echo '<link rel="stylesheet" href="estilos.css">';
        // Mostramos un mensaje para confirmar la conexión
        echo '<h1>Informe de Vehículos</h1>';

        // Abrimos la tabla del informe
        echo "<table>";

        // Creamos la fila de encabezados
        echo "<tr>";

        // Definimos las columnas
        echo "<th>ID</th>";
        echo "<th>Fabricante</th>";
        echo "<th>Modelo</th>";
        echo "<th>Color</th>";
        echo "<th>Precio</th>";

        // Cerramos la fila de encabezados
        echo "</tr>";

        // Consultamos los vehículos incluyendo su precio
        $sql = "SELECT idVehiculo, fabricante, modelo, color, precio
                FROM vehiculo
                ORDER BY fabricante ASC, modelo ASC, color ASC";

        // Ejecutamos la consulta SQL
        $stmt = $conexion->query($sql);

        // Recuperamos todos los registros y los convertimos en objetos Vehiculo
        $lsVehiculos = $stmt->fetchAll(
            PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE,
            Vehiculo::class
        );
        
        
        $fabricante = "";// Declaramos las variables para controlar los grupos     
        $modelo = ""; // Declaramos la variable para controlar los modelos
        $i = 0; // Inicializamos el indice para recorrer el array
        $cantidadVehiculos = count($lsVehiculos); // Obtenemos la cantidad total de vehiculos
        $cuentaFabricantes = 0; // Inicializamos el contador de fabricantes
        $cuentaModelos = 0; // Inicializamos el contador de modelos
        $cuentaVehiculos = 0; // Inicializamos el contador de vehiculos

        // Recorremos los vehículos mientras queden registros
        while($i < $cantidadVehiculos)
        {
            $vehiculo = $lsVehiculos[$i];// Obtenemos el vehículo actual
            $fabricante = $vehiculo->fabricante;// Obtenemos el fabricante del vehículo
            $cuentaFabricantes++;// Aumentamos el contador de fabricantes

            // Inicializamos el precio total del fabricante
            $totalPrecioFabricante = 0;
            // Inicializamos el número de vehículos del fabricante
            $cuentaVehiculosFabricante = 0;

            // Mostramos el fabricante como una fila de la tabla
            echo "<tr>";
            echo "<td colspan='5' class='fabricante'>" . $fabricante . "</td>";
            echo "</tr>";
            
            $cuentaModelos = 0; // Reiniciamos el contador de modelos para cada fabricante
            while($i < $cantidadVehiculos && // Recorremos los vehículos del mismo fabricante
                $lsVehiculos[$i]->fabricante == $fabricante)
            {
                $vehiculo = $lsVehiculos[$i]; // Obtenemos el vehículo actual
                $modelo = $vehiculo->modelo; // Obtenemos el modelo del vehículo
                $cuentaModelos++; // Aumentamos el contador de modelos

                // Inicializamos la suma de precios del modelo
                $totalPrecioModelo = 0;

                // Mostramos el modelo como una fila de la tabla
                echo "<tr>";
                echo "<td colspan='5' class='modelo'>" . $modelo . "</td>";
                echo "</tr>";

                // Reiniciamos el contador de vehículos para cada modelo
                $cuentaVehiculos = 0;

                // Recorremos los vehículos del mismo fabricante y modelo
                while($i < $cantidadVehiculos &&
                    $lsVehiculos[$i]->fabricante == $fabricante &&
                    $lsVehiculos[$i]->modelo == $modelo)
                {
                    $vehiculo = $lsVehiculos[$i]; // Obtenemos el vehículo actual
                        
                        
                        echo "<tr>";// Abrimos una fila para el vehículo
                        echo "<td>" . $vehiculo->idVehiculo . "</td>";// Mostramos el identificador
                        echo "<td>" . $vehiculo->fabricante . "</td>";// Mostramos el fabricante
                        echo "<td>" . $vehiculo->modelo . "</td>";// Mostramos el modelo
                        echo "<td class='color'>" . $vehiculo->color . "</td>";// Mostramos el color
                        echo "<td>" . number_format($vehiculo->precio, 2, ',', '.') . " €</td>";// Mostramos el precio
                        echo "</tr>";// Cerramos la fila
                    $cuentaVehiculos++; // Aumentamos el contador de vehículos
                    // Sumamos el precio del vehículo actual
                    $totalPrecioModelo = $totalPrecioModelo + $vehiculo->precio;

                    // Sumamos el precio al total del fabricante
                    $totalPrecioFabricante = $totalPrecioFabricante + $vehiculo->precio;

                    // Contamos los vehículos del fabricante
                    $cuentaVehiculosFabricante++;

                    $i++; // Avanzamos a la siguiente posición del array
                }

                 // Mostramos los totales del modelo dentro de la tabla
                echo "<tr>";
                echo "<td colspan='5' class='cuenta'>Total de vehículos del modelo " . $modelo . ": " . $cuentaVehiculos . "</td>";
                echo "</tr>";

                $precioMedioModelo = $totalPrecioModelo / $cuentaVehiculos;

                echo "<tr>";
                echo "<td colspan='5' class='cuenta'>Precio total: " . number_format($totalPrecioModelo, 2, ',', '.') . " €</td>";
                echo "</tr>";

                echo "<tr>";
                echo "<td colspan='5' class='cuenta'>Precio medio: " . number_format($precioMedioModelo, 2, ',', '.') . " €</td>";
                echo "</tr>";
            }

            // Mostramos los totales del fabricante dentro de la tabla
            echo "<tr>";
            echo "<td colspan='5' class='cuenta'>Total de modelos de " . $fabricante . ": " . $cuentaModelos . "</td>";
            echo "</tr>";

            $precioMedioFabricante = $totalPrecioFabricante / $cuentaVehiculosFabricante;

            echo "<tr>";
            echo "<td colspan='5' class='cuenta'>Precio total de " . $fabricante . ": " . number_format($totalPrecioFabricante, 2, ',', '.') . " €</td>";
            echo "</tr>";

            echo "<tr>";
            echo "<td colspan='5' class='cuenta'>Precio medio de " . $fabricante . ": " . number_format($precioMedioFabricante, 2, ',', '.') . " €</td>";
            echo "</tr>";

        }

        // Mostramos el total de fabricantes al final de la tabla
        echo "<tr>";
        echo "<td colspan='5' class='cuenta'>Total de fabricantes: " . $cuentaFabricantes . "</td>";
        echo "</tr>";

        // Cerramos la tabla del informe
        echo "</table>";

        // Mostramos los registros
       /*foreach($lsVehiculos as $vehiculo)
        {
            echo $vehiculo->idVehiculo . " - ";// Mostramos el identificador del vehículo
            echo $vehiculo->fabricante . " - ";// Mostramos el fabricante
            echo $vehiculo->modelo . " - ";// Mostramos el modelo
            echo $vehiculo->color . "<br>";// Mostramos el color y saltamos a la siguiente línea
        }*/
    }
    // Capturamos los errores producidos durante la conexión o consulta
    catch(PDOException $p_error)
    {
        echo $p_error->getMessage();// Mostramos el mensaje del error
    }

?>
