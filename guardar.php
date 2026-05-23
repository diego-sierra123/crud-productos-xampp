<?php
// ============================================
//  guardar.php — Inserta o actualiza productos
// ============================================

require_once 'conexion.php';

function guardarProducto(array $datos): array {
    // Validación básica
    $errores = [];

    if (empty(trim($datos['nombre'] ?? ''))) {
        $errores[] = 'El nombre es obligatorio.';
    }
    if (!isset($datos['precio']) || !is_numeric($datos['precio']) || $datos['precio'] < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual a 0.';
    }
    if (!isset($datos['stock']) || !is_numeric($datos['stock']) || $datos['stock'] < 0) {
        $errores[] = 'El stock debe ser un número mayor o igual a 0.';
    }

    if (!empty($errores)) {
        return ['exito' => false, 'errores' => $errores];
    }

    $pdo = getConexion();

    // Si viene un id => UPDATE, si no => INSERT
    if (!empty($datos['id'])) {
        $sql = "UPDATE productos
                SET nombre      = :nombre,
                    descripcion = :descripcion,
                    precio      = :precio,
                    stock       = :stock
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'      => trim($datos['nombre']),
            ':descripcion' => trim($datos['descripcion'] ?? ''),
            ':precio'      => (float) $datos['precio'],
            ':stock'       => (int)   $datos['stock'],
            ':id'          => (int)   $datos['id'],
        ]);

        return ['exito' => true, 'mensaje' => 'Producto actualizado correctamente.', 'id' => (int) $datos['id']];

    } else {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock)
                VALUES (:nombre, :descripcion, :precio, :stock)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'      => trim($datos['nombre']),
            ':descripcion' => trim($datos['descripcion'] ?? ''),
            ':precio'      => (float) $datos['precio'],
            ':stock'       => (int)   $datos['stock'],
        ]);

        return ['exito' => true, 'mensaje' => 'Producto guardado correctamente.', 'id' => (int) $pdo->lastInsertId()];
    }
}

function eliminarProducto(int $id): array {
    $pdo = getConexion();

    $sql  = "DELETE FROM productos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() > 0
        ? ['exito' => true,  'mensaje' => 'Producto eliminado.']
        : ['exito' => false, 'mensaje' => 'Producto no encontrado.'];
}

// Si se llama directamente, procesa el formulario/JSON enviado
if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    header('Content-Type: application/json; charset=utf-8');

    // Acepta JSON crudo o form-data
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $method = strtoupper($_SERVER['REQUEST_METHOD']);

    if ($method === 'DELETE' || ($method === 'POST' && ($input['_method'] ?? '') === 'DELETE')) {
        $id = (int) ($input['id'] ?? 0);
        echo json_encode($id > 0 ? eliminarProducto($id) : ['exito' => false, 'mensaje' => 'ID inválido.']);

    } elseif ($method === 'POST') {
        echo json_encode(guardarProducto($input));

    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido. Usa POST.']);
    }
}