<?php
// Vista de index sede (Vista Administrativa Premium)
// Los datos vienen del controlador: $registros
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --white: #ffffff;
    }

    .premium-list-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .list-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: -40px;
        position: relative;
        overflow: hidden;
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
    }

    .btn-hero-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        background: #f8fafc;
    }

    /* Stats Cards */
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
    }

    .stat-info .stat-label {
        font-size: 13px;
        color: var(--slate-500);
        margin-top: 4px;
        font-weight: 700;
    }

    /* Table Section */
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
        padding: 24px;
        font-size: 15px;
        color: var(--slate-700);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .premium-table tbody tr:hover {
        background: #f0fdf4;
    }

    .sede-id-badge {
        font-weight: 800;
        color: #2563eb;
        background: #eff6ff;
        padding: 4px 12px;
        border-radius: 8px;
    }

    .sede-name-container {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .sede-icon-box {
        width: 40px;
        height: 40px;
        background: #f1f5f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sena-green);
    }

    .action-group-premium {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .action-btn-premium {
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

    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-view:hover { background: var(--sena-green); color: white; transform: rotate(8deg) scale(1.1); }
    
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-edit:hover { background: #2563eb; color: white; transform: rotate(8deg) scale(1.1); }

    .btn-delete { background: #fff1f2; color: #e11d48; }
    .btn-delete:hover { background: #e11d48; color: white; transform: rotate(8deg) scale(1.1); }
</style>

<div class="main-content premium-list-container">
    <!-- Hero Header -->
    <div class="list-hero fade-in">
        <div class="hero-content-wrapper">
            <div class="hero-title-group animate-up" style="animation-delay: 0.1s;">
                <h1>Sedes Físicas</h1>
                <p>Gestión de ubicaciones y campus de formación del centro.</p>
                <div class="glass-premium" style="margin-top: 24px; padding: 12px 24px; border-radius: 100px; display: flex; align-items: center; gap: 12px; max-width: 400px;">
                    <i data-lucide="search" style="width: 18px; opacity: 0.6;"></i>
                    <input type="text" placeholder="Buscar por nombre de sede..." style="background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 14px; font-weight: 500;">
                </div>
            </div>
            <div class="hero-actions animate-up" style="animation-delay: 0.2s;">
                <a href="<?php echo BASE_PATH; ?>sede/crear" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Añadir Sede
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-floating-grid">
        <div class="stat-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon-wrapper" style="background: #f0fdf4; color: var(--sena-green);">
                <i data-lucide="map"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Sedes</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #3b82f6;">
                <i data-lucide="navigation"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Infraestructura</div>
                <div class="stat-label">Operativa</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.5s;">
            <div class="stat-icon-wrapper" style="background: #fef9c3; color: #a16207;">
                <i data-lucide="layout"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Gestión</div>
                <div class="stat-label">SENA Hub</div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-section animate-up" style="animation-delay: 0.6s;">
        <!-- Mensajes de Estado -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #dcfce7; color: #166534; padding: 18px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #bbf7d0;">
                <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 18px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca;">
                <i data-lucide="alert-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="premium-table-wrapper">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Código</th>
                        <th>Identificación de la Sede</th>
                        <th style="text-align: right;">Acciones de Gestión</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 80px 40px; color: var(--slate-500);">
                                <i data-lucide="map-pin" style="width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.2;"></i>
                                <p style="font-size: 16px; font-weight: 700;">No se encontraron sedes configuradas</p>
                                <a href="<?php echo BASE_PATH; ?>sede/crear" class="btn-hero-add" style="display: inline-flex; margin-top: 20px; background: var(--sena-green); color: white;">Crear Primera Sede</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td><span class="sede-id-badge">#<?php echo $it['sede_id']; ?></span></td>
                                <td>
                                    <div class="sede-name-container">
                                        <div class="sede-icon-box">
                                            <i data-lucide="home" style="width: 18px;"></i>
                                        </div>
                                        <span style="font-weight: 800; color: var(--slate-900); font-size: 16px;">
                                            <?php echo htmlspecialchars($it['sede_nombre']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>sede/ver/<?php echo $it['sede_id']; ?>" class="action-btn-premium btn-view" title="Ver Detalles">
                                            <i data-lucide="eye" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>sede/editar/<?php echo $it['sede_id']; ?>" class="action-btn-premium btn-edit" title="Editar">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </a>
                                        <button onclick="confirmDelete(<?php echo $it['sede_id']; ?>)" class="action-btn-premium btn-delete" title="Eliminar">
                                            <i data-lucide="trash-2" style="width: 18px;"></i>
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
        if (confirm('¿Está seguro de eliminar esta sede? Se podrían ver afectados los ambientes asociados.')) {
            window.location.href = `<?php echo BASE_PATH; ?>sede/eliminar/${id}`;
        }
    }
</script>
