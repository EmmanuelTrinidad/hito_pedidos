<?php
class DetallePedido {
    private $pdo;

    public function __construct(){
        try {
            $db = new Conexion();
            $this->pdo = $db->Iniciar();
        }
        catch (Exeption $e){
            die("ERROR al inciar la conecion en DetallePedido: " . $e->getMessage());

        }
    }

    public function insertarDetalle($id_pedido, $id_libro, $cantidad, $subtotal){
        $query = "INSERT INTO detalle_pedido (id_pedido, id_libro, cantidad, subtotal) values (:id_pedido, :id_libro, :cantidad, :subtotal)";

        try{

            $stmt = $this->pdo->prepare($query);
            return $stmt->execute([
                ':id_pedido' => $id_pedido,
                ':id_libro' => $id_libro,
                ':cantidad' => $cantidad,
                ':subtotal' => $subtotal
            ]);
        }
        catch (PDOExeption $e){
            echo "ERROR al intertar detalle: " . $e->getMessage();
            return false;
        }
    }

        public function obtenerDetalles($id_pedido){
            $query = "SELECT dp.cantidad, dp,subtotal, l.titulo FROM detalle_pedido dp JOIN libro l ON dp.id_libro = l.id_libro WHERE dp.id_pedido = ;id_pedido";
            try{
                $stmt = $this->pdo->prepare($query);
                $stmt->execute([':id_pedido' => $id_pedido]);

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e){
                echo "ERROR al obtener detalles: " . $e->getMessage();
                return [];
            }
        }
}

?>