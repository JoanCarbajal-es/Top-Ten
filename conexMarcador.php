<?php
    class conexMarcador{
        public $usuario = "root";
        public $clave = "root";
        public $bbdd = "marcador";
        public $conexion;

        public function __construct() {
            try {
                $this->conexion = new PDO('mysql:host=mysql;port=3306;dbname=' . $this->bbdd, $this->usuario, $this->clave);
                $this->conexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // echo "<p> Se ha conectado a la base de datos <p>";
            } catch (PDOException $e) {
                echo $e->getMessage();
            }
        }

        function getConexion(){
            return $this->conexion;
        }
    }

?>