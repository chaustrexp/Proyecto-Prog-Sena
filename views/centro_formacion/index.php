<?php
// Vista de index centro_formacion (Vista Administrativa Premium)
// Los datos vienen del controlador: $data['registros']
$registros = $data['registros'] ?? [];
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
    }

    .premium-table th {
        padding: 24px;
        font-size: 12px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        background: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
        text-align: left;
    }

    .premium-table td {
        padding: 24px;
        font-size: 15px;
        color: var(--slate-700);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .premium-table tr:hover {
        background: #f0fdf4;
    }

    .center-id-badge {
        font-weight: 800;
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 4px 12px;
        border-radius: 8px;
    }

    .status-capsule {
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #dcfce7;
        color: #166534;
    }

    .action-group-premium {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-action-premium {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-view:hover { background: var(--sena-green); color: white; transform: scale(1.1); }
    
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-edit:hover { background: #2563eb; color: white; transform: scale(1.1); }
</style>

<div class="main-content premium-list-container">
    <div class="list-hero">
        <div class="hero-content-wrapper">
            <div class="hero-title-group">
                <h1>Centros de Formación</h1>
                <p>Configuración y gestión de los centros académicos SENA autorizados.</p>
            </div>
            <div class="hero-actions">
                <a href="<?php echo BASE_PATH; ?>centro_formacion/crear" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Nuevo Centro
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-floating-grid">
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #f0fdf4; color: var(--sena-green);">
                <i data-lucide="building-2"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Centros</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #3b82f6;">
                <i data-lucide="shield-check"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Activos</div>
                <div class="stat-label">Estado de Red</div>
            </div>
        </div>
    </div>

    <!-- Table content -->
    <div class="table-section">
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #dcfce7; color: #166534; padding: 18px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #bbf7d0;">
                <i data-lucide="check-circle" style="width: 22px; height: 22px;"></i>
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="premium-table-wrapper">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Código ID</th>
                        <th>Nombre del Centro</th>
                        <th>Administrador / Correo</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Gestión</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 80px 40px; color: var(--slate-500);">
                                <i data-lucide="building" style="width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.3;"></i>
                                <p style="font-size: 16px; font-weight: 600;">No se encontraron centros registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td><span class="center-id-badge">#<?php echo $it['cent_id']; ?></span></td>
                                <td>
                                    <div style="font-weight: 800; color: var(--slate-900); font-size: 16px;">
                                        <?php echo htmlspecialchars($it['cent_nombre']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--slate-400);">
                                            <i data-lucide="mail" style="width: 16px; height: 16px;"></i>
                                        </div>
                                        <span style="font-weight: 600; color: var(--slate-600);"><?php echo htmlspecialchars($it['correo'] ?? 'No asignado'); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-capsule">
                                        <span style="width: 6px; height: 6px; background: currentColor; border-radius: 50%;"></span>
                                        <?php echo $it['estado'] ?? 'Activo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>centro_formacion/ver/<?php echo $it['cent_id']; ?>" class="btn-action-premium btn-view" title="Detalles">
                                            <i data-lucide="eye" style="width: 20px; height: 20px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>centro_formacion/editar/<?php echo $it['cent_id']; ?>" class="btn-action-premium btn-edit" title="Editar">
                                            <i data-lucide="edit-3" style="width: 20px; height: 20px;"></i>
                                        </a>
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
</script>
