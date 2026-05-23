<?php
// ============================================
//  index.php — Interfaz principal del sistema
// ============================================

require_once 'conexion.php';
require_once 'listar.php';

$productos = listarProductos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Productos</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            color: #333;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 24px;
            color: #2c3e50;
        }

        /* ---- FORMULARIO ---- */
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            max-width: 600px;
            margin: 0 auto 32px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }

        .card h2 {
            margin-bottom: 16px;
            color: #34495e;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: .95rem;
            transition: border-color .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-row {
            display: flex;
            gap: 12px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .btn {
            padding: 10px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: .95rem;
            font-weight: 600;
            transition: opacity .2s;
        }

        .btn:hover {
            opacity: .85;
        }

        .btn-primary {
            background: #3498db;
            color: #fff;
        }

        .btn-danger {
            background: #e74c3c;
            color: #fff;
            padding: 6px 14px;
            font-size: .85rem;
        }

        .btn-warning {
            background: #f39c12;
            color: #fff;
            padding: 6px 14px;
            font-size: .85rem;
        }

        .btn-secondary {
            background: #95a5a6;
            color: #fff;
            margin-left: 8px;
        }

        /* ---- TABLA ---- */
        .table-wrapper {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
            overflow-x: auto;
        }

        .table-wrapper h2 {
            margin-bottom: 16px;
            color: #34495e;
            font-size: 1.1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #2c3e50;
            color: #fff;
            padding: 10px 14px;
            text-align: left;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        tbody tr:hover {
            background: #eaf4fd;
        }

        tbody td {
            padding: 10px 14px;
            font-size: .9rem;
            border-bottom: 1px solid #eee;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: .78rem;
            font-weight: 700;
        }

        .badge-ok {
            background: #d5f5e3;
            color: #27ae60;
        }

        .badge-low {
            background: #fdebd0;
            color: #e67e22;
        }

        .badge-out {
            background: #fadbd8;
            color: #e74c3c;
        }

        /* ---- ALERTAS ---- */
        #alerta {
            max-width: 600px;
            margin: 0 auto 16px;
            padding: 12px 18px;
            border-radius: 6px;
            font-weight: 600;
            display: none;
        }

        #alerta.exito {
            background: #d5f5e3;
            color: #1e8449;
            display: block;
        }

        #alerta.error {
            background: #fadbd8;
            color: #922b21;
            display: block;
        }
    </style>
</head>

<body>

    <h1>📦 Sistema de Productos</h1>

    <div id="alerta"></div>

    <!-- FORMULARIO -->
    <div class="card">
        <h2 id="form-titulo">➕ Nuevo Producto</h2>

        <input type="hidden" id="producto_id">

        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" placeholder="Nombre del producto">
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" rows="2" placeholder="Descripción opcional"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="precio">Precio (COP) *</label>
                <input type="number" id="precio" placeholder="0.00" min="0" step="0.01">
            </div>
            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" placeholder="0" min="0">
            </div>
        </div>

        <button class="btn btn-primary" onclick="guardarProducto()">💾 Guardar</button>
        <button class="btn btn-secondary" onclick="limpiarFormulario()">✖ Cancelar</button>
    </div>

    <!-- TABLA -->
    <div class="table-wrapper">
        <h2>📋 Listado de Productos</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-body">
                <?php
                $cont = 1;
                foreach ($productos as $p):
                ?>
                    <tr id="fila-<?= $p['id'] ?>">
                        <td><?= $cont++ ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['descripcion']) ?></td>
                        <td>$<?= number_format($p['precio'], 2, ',', '.') ?></td>
                        <td>
                            <?php
                            $stock = (int) $p['stock'];
                            if ($stock === 0)   echo '<span class="badge badge-out">Sin stock</span>';
                            elseif ($stock < 5) echo '<span class="badge badge-low">' . $stock . ' uds</span>';
                            else               echo '<span class="badge badge-ok">' . $stock . ' uds</span>';
                            ?>
                        </td>
                        <td>
                            <button class="btn btn-danger" onclick="eliminarProducto(<?= $p['id'] ?>)">
                                🗑️ Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        // ---- Guardar / Actualizar ----
        async function guardarProducto() {
            const id = document.getElementById('producto_id').value;
            const nombre = document.getElementById('nombre').value.trim();
            const descripcion = document.getElementById('descripcion').value.trim();
            const precio = document.getElementById('precio').value;
            const stock = document.getElementById('stock').value;

            const datos = {
                nombre,
                descripcion,
                precio,
                stock
            };
            if (id) datos.id = id;

            const res = await fetch('guardar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(datos)
            });

            const json = await res.json();
            mostrarAlerta(json.exito, json.exito ? json.mensaje : json.errores.join(' | '));

            if (json.exito) {
                limpiarFormulario();
                setTimeout(() => location.reload(), 1000);
            }
        }

        // ---- Cargar datos en el formulario ----
        function editarProducto(id, nombre, descripcion, precio, stock) {
            document.getElementById('producto_id').value = id;
            document.getElementById('nombre').value = nombre;
            document.getElementById('descripcion').value = descripcion;
            document.getElementById('precio').value = precio;
            document.getElementById('stock').value = stock;
            document.getElementById('form-titulo').textContent = '✏️ Editar Producto #' + id;
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // ---- Eliminar ----
        async function eliminarProducto(id) {
            if (!confirm('¿Seguro que deseas eliminar este producto?')) return;

            const res = await fetch('guardar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id,
                    _method: 'DELETE'
                })
            });

            const json = await res.json();
            mostrarAlerta(json.exito, json.mensaje);

            if (json.exito) {
                document.getElementById('fila-' + id)?.remove();
            }
        }

        // ---- Limpiar formulario ----
        function limpiarFormulario() {
            ['producto_id', 'nombre', 'descripcion', 'precio', 'stock'].forEach(id => {
                document.getElementById(id).value = '';
            });
            document.getElementById('form-titulo').textContent = '➕ Nuevo Producto';
        }

        // ---- Mostrar alerta ----
        function mostrarAlerta(exito, msg) {
            const el = document.getElementById('alerta');
            el.textContent = msg;
            el.className = exito ? 'exito' : 'error';
            setTimeout(() => {
                el.className = '';
                el.style.display = 'none';
            }, 3500);
        }
    </script>

</body>

</html>