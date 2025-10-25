<?php 

    //                  Incluímos la conexión a la BBDD: 
    require_once 'conexion.php';

    //                  Creamos la clase jugador: 
    class Jugador {
        private $db ; //almaceno la conexión a la BBDD

        public function __construct() {
            $this->db = (new Conexion()->getConexion());
        }

        //              Propiedades de mi clase:
        //Propiedades públicas:
        
        private $nombre ;
        private $apellidos;
        private $posicion;
        private $dorsal;
        private $codigoDeBarras;
        private $nacionalidad;
        private $telefono;
        private $fechaNacimiento;


        //              metodos de mi clase:

        //Lo primero será una función a la BBDD que me devuelva todos los jugadores existentes:
        public function getTodos(){
            try {
                $sql = 'SELECT * FROM jugadores';
                $stmt = $this->db->query($sql);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "error al obtener los jugadores: " .$e->getMessage();
                return [];
            }
        }

        //función que comprobará si un jugador existe o no: 
        public function getComprobarJugador($dorsal , $codigoDeBarras){
            $sql = 'SELECT dorsal , barcode FROM jugadores WHERE dorsal=:dorsal OR barcode=:codigoDeBarras' ;
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':dorsal', $dorsal);
            $stmt->bindParam(':codigoDeBarras' , $codigoDeBarras);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        }

        //Función para crear un nuevo jugador:
        public function setJugador($nombre,$apellidos,$dorsal,$posicion,$codigoDeBarras){
            $sql = 'INSERT INTO jugadores (nombre,apellidos,dorsal,posicion,barcode)
            VALUES (:nombre,:apellidos,:dorsal,:posicion,:barcode)'; //sentencia SQL 
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellidos', $apellidos);
            $stmt->bindParam(':dorsal', $dorsal);
            $stmt->bindParam(':posicion', $posicion);
            $stmt->bindParam(':barcode', $codigoDeBarras);

            //comprobamos que no existe el dorsal o codigo de barras: 
            if($this->getComprobarJugador($dorsal,$codigoDeBarras)){
                return 'Error, el jugador ya ha sido creado';
            }else {
                $stmt->execute();
                return true;
            }
        }
    }
?>