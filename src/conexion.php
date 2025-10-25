<?php
    class Conexion {
        public function getConexion(){
            $host ="localhost";
            $db = "practicaunidad5";
            $user ="gestor";
            $pass ="12345";
            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
            try{
                $conProyecto = new PDO($dsn, $user, $pass);
                $conProyecto->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $conProyecto;
            }catch(PDOException $e){
                echo "Error en la conexión: " . $e->getMessage();
                return null;
            }
        }
    }
?>