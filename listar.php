<?php
require_once 'conexion.php';

$sql = "SELECT * FROM productos ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);

function listarProductos() {
    global $resultado;
    return $resultado;
}

function eliminarProducto($id) {
    global $conexion;
    mysqli_query($conexion, "DELETE FROM productos WHERE id = $id");
    header("Location: index.php");
}

if (isset($_GET['eliminar'])) {
    eliminarProducto($_GET['eliminar']);
}
?>