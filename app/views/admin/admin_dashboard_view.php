<?php
$participantes = $data['participantes'] ?? [];
$mensaje = $data['mensaje'] ?? null;
$counts = $data['counts'] ?? [];
$countsEntrada = $data['countsEntrada'] ?? [];
$estadoActual = $data['estadoActual'] ?? null;
$entradaActual = $data['entradaActual'] ?? null;

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<?php require_once __DIR__ . '/../partials/admin_header.php'; ?>

<main class="admin-main">
    <div class="container-admin">

        <h1>Panel de Gestión de Inscripciones</h1>

        <?php if ($mensaje): ?>
            <div class="alert-success"><?= e($mensaje) ?></div>
        <?php endif; ?>

        <h3 class="section-title">Filtrar por Estado de Pago</h3>
        <div class="stats-grid">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="stat total <?= !$estadoActual && !$entradaActual ? 'active' : '' ?>">
                Total Registros<br><strong><?= $counts['total'] ?></strong>
            </a>

            <a href="<?= BASE_URL ?>/admin/dashboard/APROBADO" class="stat approved <?= $estadoActual === 'APROBADO' ? 'active' : '' ?>">
                Aprobados<br><strong><?= $counts['aprobados'] ?></strong>
            </a>

            <a href="<?= BASE_URL ?>/admin/dashboard/PENDIENTE" class="stat pending <?= $estadoActual === 'PENDIENTE' ? 'active' : '' ?>">
                Pendientes<br><strong><?= $counts['pendientes'] ?></strong>
            </a>

            <a href="<?= BASE_URL ?>/admin/dashboard/RECHAZADO" class="stat rejected <?= $estadoActual === 'RECHAZADO' ? 'active' : '' ?>">
                Rechazados<br><strong><?= $counts['rechazados'] ?></strong>
            </a>
        </div>

        <h3 class="section-title">Filtrar por Tipo de Entrada</h3>
        <div class="stats-grid grid-secondary">
            <a href="<?= BASE_URL ?>/admin/dashboardEntrada/Academico" class="stat info <?= $entradaActual === 'Academico' ? 'active' : '' ?>">
                Académico<br><strong><?= $countsEntrada['academicos'] ?></strong>
            </a>

            <a href="<?= BASE_URL ?>/admin/dashboardEntrada/General" class="stat info <?= $entradaActual === 'General' ? 'active' : '' ?>">
                General<br><strong><?= $countsEntrada['generales'] ?></strong>
            </a>

            <a href="<?= BASE_URL ?>/admin/dashboardEntrada/Stand" class="stat info <?= $entradaActual === 'Stand' ? 'active' : '' ?>">
                Stand<br><strong><?= $countsEntrada['stands'] ?></strong>
            </a>
        </div>

        <div class="dashboard-actions">
            <a href="<?= BASE_URL ?>/admin/exportarAprobados" class="btn btn-secondary">
                📥 Descargar Aprobados (Excel)
            </a>

            <input type="text" id="searchInput" class="search-input" placeholder="Buscar por nombre, email o ID...">
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Participante</th>
                        <th>Email</th>
                        <th>Entrada</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Comprobante</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($participantes)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No se encontraron registros con este filtro.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($participantes as $p): ?>
                            <tr>
                                <td><strong>#<?= e($p['participante_id']) ?></strong></td>
                                <td><?= e($p['nombre_completo'] . ' ' . $p['apellido_completo']) ?></td>
                                <td><?= e($p['email']) ?></td>
                                <td><span class="badge-entrada"><?= e($p['tipo_entrada']) ?></span></td>
                                <td>$<?= e($p['monto']) ?></td>

                                <td>
                                    <span class="status-pill status-<?= strtolower($p['estado']) ?>">
                                        <?= e($p['estado']) ?>
                                    </span>
                                </td>

                                <td><?= date('d/m/Y', strtotime($p['fecha_registro'])) ?></td>

                                <td>
                                    <?php if (!empty($p['comprobante_url'])): ?>
                                        <?php if (strpos($p['comprobante_url'], 'PAYPHONE_ID') !== false): ?>
                                            <span class="badge bg-info text-dark" title="<?= e($p['comprobante_url']) ?>">💳 Pago Digital</span>
                                        <?php else: ?>
                                            <a href="<?= BASE_PATH . e($p['comprobante_url']) ?>" target="_blank" class="action-btn view-btn">Ver PDF</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Sin archivo</span>
                                    <?php endif; ?>
                                </td>

                                <td class="actions-cell">
                                    <a href="<?= BASE_URL ?>/admin/editarEstado/<?= e($p['participante_id']) ?>" class="action-btn edit-btn" title="Cambiar Estado">
                                        ✏️
                                    </a>

                                    <a href="<?= BASE_URL ?>/admin/eliminarTransaccion/<?= e($p['transaccion_id']) ?>"
                                        class="action-btn delete-btn"
                                        title="Eliminar"
                                        onclick="return confirm('⚠️ ¿Estás seguro? Se borrará la transacción y el registro.');">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<script>
    // Buscador en tiempo real
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        document.querySelectorAll("tbody tr").forEach(row => {
            // No ocultar la fila de "No hay registros"
            if (row.cells.length > 1) {
                row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../partials/admin_footer.php'; ?>