<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control | COVEMA COMAS SAC</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/Covema/assets/css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <aside class="sidebar">
            <h2 style="margin-bottom: 30px;">COVEMA SAC</h2>
            <nav>
    <ul style="list-style: none;">
        <li style="padding: 15px 0;">
            <a href="/Covema/Controllers/DashboardController.php" style="color:white; text-decoration:none;">
                <i data-lucide="layout-dashboard"></i> Panel Principal
            </a>
        </li>
        <li style="padding: 15px 0;">
            <a href="/Covema/Controllers/InventarioController.php" style="color:white; text-decoration:none;">
                <i data-lucide="package"></i> Inventarios
            </a>
        </li>
        <li style="padding: 15px 0;">
            <a href="#" style="color:white; text-decoration:none;"><i data-lucide="shopping-cart"></i> Pedidos</a>
        </li>
        <li style="padding: 15px 0;">
            <a href="#" style="color:white; text-decoration:none;"><i data-lucide="bar-chart-2"></i> Reportes</a>
        </li>
        <li style="padding: 15px 0;">
            <a href="/Covema/Controllers/UsuarioController.php" style="color:white; text-decoration:none;"><i data-lucide="users"></i> Usuarios</a>
        </li>
    </ul>
</nav>
        </aside>

        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center;">
                <h1>Panel de Control - Sistema Integrado</h1>
                <div class="user-info">Administrador: <strong>Edward Joel Samar</strong></div>
            </header>

            <section class="estadisticas">
                <div class="tarjeta-stat">
                    <h3>Pedidos Pendientes</h3>
                    <div class="valor">18</div>
                    <span style="color: #7f8c8d;">por despachar</span>
                </div>
                <div class="tarjeta-stat" style="border-top-color: var(--danger);">
                    <h3>Stock Crítico</h3>
                    <div class="valor" style="color: var(--danger);"><?= isset($totalAlertas) ? $totalAlertas : 0 ?></div>
                    <span style="color: #7f8c8d;">productos bajo el mínimo</span>
                </div>
                <div class="tarjeta-stat">
                    <h3>Ventas del Mes</h3>
                    <div class="valor">S/ 45,230</div>
                    <span style="color: #7f8c8d;">actualizado hoy</span>
                </div>
            </section>

            <section class="contenedor-tabla">
                <div style="padding: 20px; background: #fff; border-bottom: 1px solid #eee;">
                    <h2 style="font-size: 1.2rem; color: var(--primary);">Materiales con Stock Crítico</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Material</th>
                            <th>Categoría</th> <th>Stock Actual</th>
                            <th>Mínimo Req.</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($alertas)): ?>
                            <tr><td colspan="6" style="text-align:center;">¡Todo al día! No hay alertas de stock.</td></tr>
                        <?php else: ?>
                            <?php foreach ($alertas as $a): ?>
                            <tr>
                                <td><?= htmlspecialchars($a['codigo']) ?></td>
                                <td><?= htmlspecialchars($a['nombre']) ?></td>
                                <td><small style="color: #666;"><?= htmlspecialchars($a['categoria']) ?></small></td>
                                <td><strong><?= $a['stock'] ?></strong></td>
                                <td><?= $a['stock_minimo'] ?></td>
                                <td><span class="stock-badge critico">URGENTE</span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>