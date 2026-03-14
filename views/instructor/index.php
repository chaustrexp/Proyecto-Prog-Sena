<?php
// Vista de index instructor (Vista Administrativa Premium)
// Los datos vienen del controlador: $pageTitle, $registros, $totalInstructores, $mensaje
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-500: #64748b;
        --white: #ffffff;
    }

    .premium-list-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section para Listados */
    .list-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: -40px;
        position: relative;
        overflow: hidden;
    }

    .list-hero::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-content-wrapper {
        max-width: 1300px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-title-group h1 {
        font-size: 42px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
        text-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .hero-title-group p {
        font-size: 16px;
        opacity: 0.9;
        margin-top: 8px;
        color: rgba(255,255,255,0.9) !important;
    }

    .hero-actions {
        display: flex;
        gap: 16px;
    }

    .btn-hero-add {
        background: white;
        color: var(--sena-green);
        padding: 16px 32px;
        border-radius: 18px;
        font-weight: 800;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 15px;
        border: none;
    }

    .btn-hero-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        background: #f8fafc;
        color: var(--sena-dark-green);
    }

    /* Cards de Estadísticas Flotantes */
    .stats-floating-grid {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        padding: 0 40px;
        position: relative;
        z-index: 10;
    }

    .stat-premium-card {
        background: white;
        border-radius: 24px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid rgba(255,255,255,0.8);
    }

    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-info .stat-value {
        font-size: 28px;
        font-weight: 900;
        color: var(--slate-900);
        line-height: 1;
    }

    .stat-info .stat-label {
        font-size: 13px;
        color: var(--slate-500);
        margin-top: 4px;
        font-weight: 700;
    }

    /* Tabla Premium */
    .table-section {
        max-width: 1300px;
        margin: 40px auto 0;
        padding: 0 40px;
    }

    .premium-table-wrapper {
        background: white;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.04);
        border: 1px solid #eef2f6;
    }

    .premium-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .premium-table thead tr {
        background: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
    }

    .premium-table th {
        padding: 24px;
        font-size: 12px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .premium-table td {
        padding: 20px 24px;
        font-size: 14px;
        color: var(--slate-700);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .premium-table tbody tr:last-child td {
        border-bottom: none;
    }

    .premium-table tbody tr {
        transition: all 0.2s ease;
    }

    .premium-table tbody tr:hover {
        background: #f0fdf4; /* Sutil verde SENA */
    }

    /* Elementos dentro de la tabla */
    .instructor-id-badge {
        font-family: inherit;
        font-size: 12px;
        background: #f1f5f9;
        color: var(--slate-600);
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
    }

    .instructor-name-cell {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .instructor-avatar-mini {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sena-green);
        overflow: hidden;
    }

    .instructor-avatar-mini img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .instructor-main-info {
        display: flex;
        flex-direction: column;
    }

    .instructor-fullname {
        font-weight: 800;
        color: var(--slate-900);
        font-size: 15px;
    }

    .instructor-email-sub {
        font-size: 12px;
        color: var(--slate-500);
    }

    .status-capsule {
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-active { background: #dcfce7; color: #166534; }
    .status-inactive { background: #fee2e2; color: #991b1b; }

    /* Acciones */
    .action-group-premium {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .action-btn-circle {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-view-premium { background: #f0fdf4; color: var(--sena-green); }
    .btn-view-premium:hover { background: var(--sena-green); color: white; transform: rotate(10deg) scale(1.1); }

    .btn-edit-premium { background: #eff6ff; color: #2563eb; }
    .btn-edit-premium:hover { background: #2563eb; color: white; transform: rotate(10deg) scale(1.1); }

    .btn-delete-premium { background: #fff1f2; color: #e11d48; }
    .btn-delete-premium:hover { background: #e11d48; color: white; transform: rotate(10deg) scale(1.1); }

    /* Empty State */
    .empty-state-list {
        padding: 80px 40px;
        text-align: center;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        background: #f8fafc;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--slate-400);
    }
</style>

<div class="main-content premium-list-container">
    <!-- Hero Header -->
    <div class="list-hero">
        <div class="hero-content-wrapper">
            <div class="hero-title-group">
                <h1>Instructores</h1>
                <p>Gestión estratégica y control administrativo del personal docente.</p>
            </div>
            <div class="hero-actions">
                <a href="<?php echo BASE_PATH; ?>instructor/crear" class="btn-hero-add">
                    <i data-lucide="user-plus"></i>
                    Nuevo Instructor
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-floating-grid">
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #f0fdf4; color: var(--sena-green);">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Registrados</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #2563eb;">
                <i data-lucide="activity"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Activos</div>
                <div class="stat-label">Estado Operativo</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #fef9c3; color: #a16207;">
                <i data-lucide="award"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Gestión</div>
                <div class="stat-label">Control SENA</div>
            </div>
        </div>
    </div>

    <!-- Main Content: Table -->
    <div class="table-section">
        <!-- Mensajes de Estado -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #dcfce7; color: #166534; padding: 16px 24px; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #bbf7d0; box-shadow: 0 4px 12px rgba(22, 101, 52, 0.05);">
                <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 16px 24px; border-radius: 16px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca; box-shadow: 0 4px 12px rgba(153, 27, 27, 0.05);">
                <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="premium-table-wrapper">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Instructor / Docente</th>
                        <th>Información de Contacto</th>
                        <th>Centro de Formación</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state-list">
                                    <div class="empty-icon"><i data-lucide="users" style="width: 40px; height: 40px;"></i></div>
                                    <h3 style="font-size: 18px; color: var(--slate-800); margin: 0 0 8px;">No hay instructores disponibles</h3>
                                    <p style="color: var(--slate-500); margin-bottom: 24px;">Comience registrando un nuevo instructor para que aparezca en esta lista.</p>
                                    <a href="<?php echo BASE_PATH; ?>instructor/crear" class="btn-hero-add" style="display: inline-flex; background: var(--sena-green); color: white; margin: 0 auto;">
                                        Registrar Nuevo Instructor
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td>
                                    <span class="instructor-id-badge">#<?php echo $it['inst_id']; ?></span>
                                </td>
                                <td>
                                    <div class="instructor-name-cell">
                                        <div class="instructor-avatar-mini">
                                            <i data-lucide="user" style="width: 20px; height: 20px;"></i>
                                        </div>
                                        <div class="instructor-main-info">
                                            <span class="instructor-fullname"><?php echo htmlspecialchars(($it['inst_nombres'] ?? '') . ' ' . ($it['inst_apellidos'] ?? '')); ?></span>
                                            <span class="instructor-email-sub"><?php echo htmlspecialchars($it['inst_correo'] ?? 'Sin correo'); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-weight: 700; font-size: 14px; color: var(--slate-800);"><?php echo htmlspecialchars($it['inst_telefono'] ?: 'No registrado'); ?></span>
                                        <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.6; font-weight: 700;">Teléfono</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--sena-green);">
                                            <i data-lucide="map-pin" style="width: 16px; height: 16px;"></i>
                                        </div>
                                        <span style="font-weight: 700; font-size: 13px; color: var(--slate-700);"><?php echo htmlspecialchars($it['cent_nombre'] ?? 'S/C'); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-capsule <?php echo (($it['inst_estado'] ?? 'Activo') == 'Activo') ? 'status-active' : 'status-inactive'; ?>">
                                        <span style="width: 6px; height: 6px; background: currentColor; border-radius: 50%;"></span>
                                        <?php echo $it['inst_estado'] ?? 'Activo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>instructor/ver?id=<?php echo $it['inst_id']; ?>" class="action-btn-circle btn-view-premium" title="Visualizar Perfil">
                                            <i data-lucide="eye" style="width: 18px; height: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>instructor/editar?id=<?php echo $it['inst_id']; ?>" class="action-btn-circle btn-edit-premium" title="Modificar Datos">
                                            <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?php echo $it['inst_id']; ?>)" class="action-btn-circle btn-delete-premium" title="Eliminar Registro">
                                            <i data-lucide="trash-2" style="width: 18px; height: 18px;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    function confirmDelete(id) {
        if (confirm('¿Está seguro de que desea eliminar permanentemente a este instructor? Esta acción es irreversible.')) {
            window.location.href = `<?php echo BASE_PATH; ?>instructor/eliminar?id=${id}`;
        }
    }
</script>
