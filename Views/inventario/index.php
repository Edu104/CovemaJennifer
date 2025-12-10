<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Inventario | COVEMA</title>
    <link rel="stylesheet" href="/Covema/assets/css/estilos.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="main-content" style="padding: 20px;">
    
    <?php if (isset($_GET['view']) && $_GET['view'] == 'formulario'): ?>
        <?php 
            $editando = ($productoEditar != null);
            $accion = $editando ? "actualizar" : "crear";
            $cat_actual = $editando ? $productoEditar['categoria'] : '';
        ?>
        <h1><?= $editando ? "Editar: ".$productoEditar['nombre'] : "Nuevo Ingreso" ?></h1>
        <hr><br>
        
        <form action="/Covema/Controllers/InventarioController.php" method="POST" class="contenedor-tabla" style="padding: 30px; background: white; border-radius: 8px;">
            <input type="hidden" name="accion" value="<?= $accion ?>">
            
            <?php if($editando): ?> 
                <input type="hidden" name="id_producto" value="<?= $productoEditar['id_producto'] ?>"> 
            <?php endif; ?>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                <div style="flex:1;">
                    <label>Código:</label>
                    <input type="text" name="codigo" value="<?= $editando ? $productoEditar['codigo'] : '' ?>" required style="width:100%; padding:8px;">
                </div>
                <div style="flex:1;">
                    <label>Categoría:</label>
                    <select name="categoria" required style="width:100%; padding:8px;">
                        <option value="Planchas de Acero" <?= $cat_actual == 'Planchas de Acero' ? 'selected' : '' ?>>Planchas de Acero</option>
                        <option value="Tubería Galvanizada" <?= $cat_actual == 'Tubería Galvanizada' ? 'selected' : '' ?>>Tubería Galvanizada</option>
                        <option value="Ángulos Metálicos" <?= $cat_actual == 'Ángulos Metálicos' ? 'selected' : '' ?>>Ángulos Metálicos</option>
                        <option value="Perfiles Industriales" <?= $cat_actual == 'Perfiles Industriales' ? 'selected' : '' ?>>Perfiles Industriales</option>
                        <option value="Ferretería General" <?= $cat_actual == 'Ferretería General' ? 'selected' : '' ?>>Ferretería General</option>
                    </select>
                </div>
            </div>

            <label>Nombre Material:</label>
            <input type="text" name="nombre" value="<?= $editando ? $productoEditar['nombre'] : '' ?>" required style="width:100%; margin-bottom:15px; padding:8px;">

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                <div style="flex:1;"><label>Stock Actual:</label><input type="number" name="stock" value="<?= $editando ? $productoEditar['stock'] : '' ?>" required style="width:100%; padding:8px;"></div>
                <div style="flex:1;"><label>Stock Mínimo:</label><input type="number" name="stock_minimo" value="<?= $editando ? $productoEditar['stock_minimo'] : '5' ?>" required style="width:100%; padding:8px;"></div>
                <div style="flex:1;"><label>Precio (S/):</label><input type="number" step="0.01" name="precio" value="<?= $editando ? $productoEditar['precio'] : '' ?>" required style="width:100%; padding:8px;"></div>
            </div>

            <label>Descripción Técnica:</label>
            <textarea name="descripcion" style="width:100%; padding:8px; height:80px; margin-bottom:15px;"><?= $editando ? $productoEditar['descripcion'] : '' ?></textarea>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Guardar Cambios</button>
            <a href="/Covema/Controllers/InventarioController.php" class="btn" style="display: block; text-align: center; margin-top: 10px;">Cancelar</a>
        </form>

    <?php else: ?>
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Inventario General COVEMA</h1>
            <a href="/Covema/Controllers/InventarioController.php?view=formulario" class="btn btn-primary">Nuevo Material</a>
        </header>

        <div style="margin-bottom: 20px;">
            <form action="/Covema/Controllers/InventarioController.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="q" placeholder="Buscar por código, nombre o categoría..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" style="flex:1; padding: 10px; border: 1px solid #ddd;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Buscar</button>
            </form>
        </div>

        <section class="contenedor-tabla">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Material</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr><td colspan="6" style="text-align:center;">No hay resultados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><strong><?= $p['codigo'] ?></strong></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><span style="font-size: 0.8em; background: #eee; padding: 3px 7px; border-radius: 4px;"><?= $p['categoria'] ?></span></td>
                            <td><span class="stock-badge <?= ($p['stock'] <= $p['stock_minimo']) ? 'critico' : 'saludable' ?>"><?= $p['stock'] ?></span></td>
                            <td>S/ <?= number_format($p['precio'], 2) ?></td>
                            <td>
                                <a href="/Covema/Controllers/InventarioController.php?view=formulario&id=<?= $p['id_producto'] ?>"><i data-lucide="edit"></i></a>
                                <a href="/Covema/Controllers/InventarioController.php?accion=eliminar&id=<?= $p['id_producto'] ?>" onclick="return confirm('¿Eliminar definitivamente?')"><i data-lucide="trash" style="color:red;"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
        <br>
        <a href="/Covema/Controllers/DashboardController.php" style="font-weight:bold; color:var(--primary);"><i data-lucide="arrow-left"></i> Dashboard</a>
    <?php endif; ?>
</div>
<script>lucide.createIcons();</script>
</body>
</html>