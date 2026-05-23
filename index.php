<?php
require_once 'listar.php';
$productos = listarProductos();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial; margin: 20px; }
        .form { background: #eee; padding: 20px; margin-bottom: 20px; }
        input, textarea { display: block; margin: 10px 0; padding: 8px; width: 300px; }
        button { background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .producto { border: 1px solid #ccc; padding: 10px; margin: 10px 0; }
        .eliminar { color: red; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Productos</h1>
    
    <?php if(isset($_GET['mensaje'])): ?>
        <p style="color: green;"><?php echo $_GET['mensaje']; ?></p>
    <?php endif; ?>
    
    <div class="form">
        <h2>Agregar Producto</h2>
        <form action="guardar.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <textarea name="descripcion" placeholder="Descripción"></textarea>
            <input type="number" step="0.01" name="precio" placeholder="Precio" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <button type="submit">Guardar</button>
        </form>
    </div>
    
    <h2>Lista de Productos</h2>
    
    <?php while($row = mysqli_fetch_assoc($productos)): ?>
        <div class="producto">
            <strong><?php echo $row['nombre']; ?></strong><br>
            <?php echo $row['descripcion']; ?><br>
            Precio: $<?php echo $row['precio']; ?><br>
            Stock: <?php echo $row['stock']; ?><br>
            <a href="?eliminar=<?php echo $row['id']; ?>" class="eliminar" onclick="return confirm('¿Eliminar?')">Eliminar</a>
        </div>
    <?php endwhile; ?>
</body>
</html>