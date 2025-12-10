<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | COVEMA</title>
    <link rel="stylesheet" href="/Covema/assets/css/estilos.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="main-content" style="padding: 20px;">
    
    <?php if (isset($_GET['status'])): ?>
        <div class="alert-box alert-<?= in_array($_GET['status'], ['error', 'error_admin']) ? 'danger' : 'success' ?>" style="margin-bottom: 20px;">
            <?php
            switch($_GET['status']) {
                case 'creado': echo '✅ Usuario creado exitosamente'; break;
                case 'actualizado': echo '✅ Usuario actualizado correctamente'; break;
                case 'eliminado': echo '✅ Usuario eliminado'; break;
                case 'error_admin': echo '❌ No se puede eliminar al administrador principal'; break;
                case 'error': echo '❌ Error en la operación'; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['view']) && $_GET['view'] == 'formulario'): ?>
        <?php 
            $editando = ($usuarioEditar != null);
            $accion = $editando ? "actualizar" : "crear";
            $rol_actual = $editando ? $usuarioEditar['rol'] : '';
        ?>
        <h1><?= $editando ? "Editar: ".$usuarioEditar['nombre'] : "Nuevo Usuario" ?></h1>
        <hr><br>
        
        <form action="/Covema/Controllers/UsuarioController.php" method="POST" class="contenedor-tabla" style="padding: 30px; background: white; border-radius: 8px;">
            <input type="hidden" name="accion" value="<?= $accion ?>">
            
            <?php if($editando): ?> 
                <input type="hidden" name="id_usuario" value="<?= $usuarioEditar['id_usuario'] ?>"> 
            <?php endif; ?>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                <div style="flex:1;">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nombre" value="<?= $editando ? htmlspecialchars($usuarioEditar['nombre']) : '' ?>" required style="width:100%; padding:8px;">
                </div>
                <div style="flex:1;">
                    <label>Usuario:</label>
                    <input type="text" name="usuario" value="<?= $editando ? htmlspecialchars($usuarioEditar['usuario']) : '' ?>" required style="width:100%; padding:8px;">
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                <div style="flex:1;">
                    <label>Contraseña <?= $editando ? '(dejar vacío para no cambiar)' : '' ?>:</label>
                    <input type="password" name="password" <?= $editando ? '' : 'required' ?> style="width:100%; padding:8px;" placeholder="<?= $editando ? 'Dejar vacío para mantener' : 'Ingrese contraseña' ?>">
                </div>
                <div style="flex:1;">
                    <label>Rol:</label>
                    <select name="rol" required style="width:100%; padding:8px;">
                        <option value="admin" <?= $rol_actual == 'admin' ? 'selected' : '' ?>>Administrador</option>
                        <option value="ventas" <?= $rol_actual == 'ventas' ? 'selected' : '' ?>>Ventas</option>
                        <option value="almacen" <?= $rol_actual == 'almacen' ? 'selected' : '' ?>>Almacén</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Estado:</label>
                <select name="estado" required style="width:100%; padding:8px;">
                    <option value="1" <?= $editando && $usuarioEditar['estado'] == 1 ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= $editando && $usuarioEditar['estado'] == 0 ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Guardar Cambios</button>
            <a href="/Covema/Controllers/UsuarioController.php" class="btn" style="display: block; text-align: center; margin-top: 10px;">Cancelar</a>
        </form>

    <?php else: ?>
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1><i data-lucide="users"></i> Gestión de Usuarios</h1>
            <a href="/Covema/Controllers/UsuarioController.php?view=formulario" class="btn btn-primary">+ Nuevo Usuario</a>
        </header>

        <div style="margin-bottom: 20px;">
            <form action="/Covema/Controllers/UsuarioController.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="q" placeholder="Buscar por nombre, usuario o rol..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" style="flex:1; padding: 10px; border: 1px solid #ddd;">
                <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Buscar</button>
            </form>
        </div>

        <section class="contenedor-tabla">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr><td colspan="7" style="text-align:center;">No hay usuarios registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><strong>#<?= $u['id_usuario'] ?></strong></td>
                            <td><?= htmlspecialchars($u['nombre']) ?></td>
                            <td><?= htmlspecialchars($u['usuario']) ?></td>
                            <td>
                                <span style="font-size: 0.85em; background: <?= $u['rol']=='admin' ? '#3498db' : ($u['rol']=='ventas' ? '#27ae60' : '#95a5a6') ?>; color: white; padding: 4px 8px; border-radius: 4px;">
                                    <?= strtoupper($u['rol']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="stock-badge <?= $u['estado'] == 1 ? 'saludable' : 'critico' ?>">
                                    <?= $u['estado'] == 1 ? 'ACTIVO' : 'INACTIVO' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <a href="/Covema/Controllers/UsuarioController.php?view=formulario&id=<?= $u['id_usuario'] ?>" title="Editar"><i data-lucide="edit"></i></a>
                                <?php if ($u['id_usuario'] != 1): ?>
                                <a href="/Covema/Controllers/UsuarioController.php?accion=eliminar&id=<?= $u['id_usuario'] ?>" onclick="return confirm('¿Eliminar usuario?')" title="Eliminar"><i data-lucide="trash" style="color:red;"></i></a>
                                <?php endif; ?>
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