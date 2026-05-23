<?php
// ============================================
//  listar.php — Consulta todos los productos
// ============================================

require_once 'conexion.php';

function listarProductos(): array {
    $pdo = getConexion();

    $sql = "SELECT id, nombre, descripcion, precio, stock, created_at
            FROM productos
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

function buscarProductoPorId(int $id): array|false {
    $pdo = getConexion();

    $sql = "SELECT id, nombre, descripcion, precio, stock
            FROM productos
            WHERE id = :id
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}

// Si se llama directamente como API devuelve JSON
if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    header('Content-Type: application/json; charset=utf-8');

    if (isset($_GET['id'])) {
        $producto = buscarProductoPorId((int) $_GET['id']);
        echo json_encode($producto ?: ['error' => 'Producto no encontrado']);
    } else {
        $productos = listarProductos();
        echo json_encode($productos);
    }
}