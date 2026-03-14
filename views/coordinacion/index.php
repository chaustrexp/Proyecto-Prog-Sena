<?php
// Vista de index coordinacion (Vista Administrativa Premium)
$registros = $data['registros'] ?? [];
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

    .list-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(57, 169, 0, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-content-wrapper {
        max-width: 1400px;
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

    .btn-hero-add {
        background: var(--sena-green);
        color: white;
        padding: 16px 32px;
        border-radius: 18px;
        font-weight: 800;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
        transition: all 0.3s ease;
    }

    .btn-hero-add:hover { transform: translateY(-3px); background: var(--sena-dark-green); }

    /* Stats floating */
    .stats-floating-grid {
        max-width: 1400px;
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
        background: #f0fdf4;
        color: var(--sena-green);
    }

    .stat-info .stat-value { font-size: 28px; font-weight: 900; color: var(--slate-900); }
    .stat-info .stat-label { font-size: 13px; color: var(--slate-500); font-weight: 700; }

    /* Table Section */
    .table-section {
        max-width: 1400px;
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

    .premium-table { width: 100%; border-collapse: collapse; text-align: left; }

    .premium-table th {
        padding: 24px;
        font-size: 12px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 1px;
        background: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
    }

    .premium-table td { padding: 20px 24px; font-size: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

    .status-pill {
        display: inline-flex;
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-activo { background: #dcfce7; color: #166534; }
    .status-inactivo { background: #fee2e2; color: #991b1b; }

    .action-group-premium {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-action {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-del { background: #fff1f2; color: #e11d48; }

    .btn-action:hover { transform: translateY(-2px); filter: brightness(0.95); }
</style>

<div class="main-content premium-list-container">
    <div class="list-hero">
        <div class="hero-content-wrapper">
            <div class="hero-title-group">
                <h1>Coordinaciones</h1>
                <p>Estructura administrativa y supervisión académica por área.</p>
            </div>
            <div class="hero-actions">
                <a href="<?php echo BASE_PATH; ?>coordinacion/crear" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Nueva Coordinación
                </a>
            </div>
        </div>
    </div>

    <div class="stats-floating-grid">
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper">
                <i data-lucide="shield"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Entidades</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #2563eb;">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Gestión</div>
                <div class="stat-label">Nivel Administrativo</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #fff8eb; color: #b45309;">
                <i data-lucide="briefcase"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Integral</div>
                <div class="stat-label">Visión SENA</div>
            </div>
        </div>
    </div>

    <div class="table-section">
        <!-- Mensajes de Estado -->
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #dcfce7; color: #166534; padding: 18px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #bbf7d0;">
                <i data-lucide="check-circle"></i>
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
                        <th style="width: 80px;">ID</th>
                        <th>Nombre de Coordinación</th>
                        <th>Centro de Formación</th>
                        <th>Correo de Enlace</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Operaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 100px 40px;">
                                <i data-lucide="layers" style="width: 64px; height: 64px; margin-bottom: 20px; opacity: 0.1;"></i>
                                <p style="font-size: 18px; font-weight: 800; color: var(--slate-500);">No hay coordinaciones registradas</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td><span style="font-weight: 800; color: var(--slate-900);">#<?php echo $it['coord_id']; ?></span></td>
                                <td>
                                    <div style="font-weight: 800; color: var(--slate-900); font-size: 16px;">
                                        <?php echo htmlspecialchars($it['coord_nombre']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--slate-600); font-weight: 600;">
                                        <i data-lucide="building" style="width: 14px; color: var(--sena-green);"></i>
                                        <?php echo htmlspecialchars($it['cent_nombre']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 14px; color: var(--slate-500); font-weight: 500;">
                                        <?php echo htmlspecialchars($it['correo'] ?? 'No asignado'); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill status-<?php echo strtolower($it['estado'] ?? 'Activo'); ?>">
                                        <?php echo htmlspecialchars($it['estado'] ?? 'Activo'); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>coordinacion/ver/<?php echo $it['coord_id']; ?>" class="btn-action btn-view" title="Ver Detalle">
                                            <i data-lucide="eye" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>coordinacion/editar/<?php echo $it['coord_id']; ?>" class="btn-action btn-edit" title="Editar">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>coordinacion/eliminar/<?php echo $it['coord_id']; ?>" 
                                           onclick="return confirm('¿Está seguro de eliminar esta coordinación?')" 
                                           class="btn-action btn-del" title="Eliminar">
                                            <i data-lucide="trash-2" style="width: 18px;"></i>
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
