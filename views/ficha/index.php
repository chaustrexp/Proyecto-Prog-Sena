<?php
// Vista de index ficha (Vista Administrativa Premium)
$registros = $data['registros'] ?? $registros ?? [];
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
        color: #ffffff !important;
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
        background: white; border-radius: 24px; padding: 24px; display: flex; align-items: center; gap: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.8);
    }

    .stat-icon-wrapper {
        width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center;
        background: #f0fdf4; color: var(--sena-green);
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
        background: white; border-radius: 32px; overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.04); border: 1px solid #eef2f6;
    }

    .premium-table { width: 100%; border-collapse: collapse; text-align: left; }

    .premium-table th {
        padding: 24px; font-size: 12px; font-weight: 800; color: var(--slate-500);
        text-transform: uppercase; letter-spacing: 1px; background: #f8fafc; border-bottom: 2px solid #f1f5f9;
    }

    .premium-table td { padding: 20px 24px; font-size: 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

    .ficha-badge {
        font-weight: 800; color: var(--sena-green); background: #f0fdf4; padding: 6px 12px; border-radius: 10px;
        font-family: 'Monaco', monospace; font-size: 15px; border: 1px solid #dcfce7;
    }

    .jornada-tag {
        display: inline-flex; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 800; text-transform: uppercase;
        background: #eff6ff; color: #2563eb;
    }

    .instructor-chip {
        display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--slate-700);
    }

    .action-group-premium {
        display: flex; gap: 8px; justify-content: flex-end;
    }

    .btn-action {
        width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        transition: all 0.3s ease; text-decoration: none;
    }

    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-del { background: #fff1f2; color: #e11d48; }

    .btn-action:hover { transform: translateY(-2px); filter: brightness(0.95); }
</style>

<div class="main-content premium-list-container">
    <div class="list-hero fade-in">
        <div class="hero-content-wrapper">
            <div class="hero-title-group animate-up" style="animation-delay: 0.1s;">
                <h1>Fichas de Formación</h1>
                <p>Gestión de grupos, etapas lectivas y programación académica.</p>
                <div class="glass-premium" style="margin-top: 24px; padding: 12px 24px; border-radius: 100px; display: flex; align-items: center; gap: 12px; max-width: 400px;">
                    <i data-lucide="search" style="width: 18px; opacity: 0.6;"></i>
                    <input type="text" placeholder="Buscar por número o programa..." style="background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 14px; font-weight: 500;">
                </div>
            </div>
            <div class="hero-actions animate-up" style="animation-delay: 0.2s;">
                <a href="<?php echo BASE_PATH; ?>ficha/crear" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Nueva Ficha
                </a>
            </div>
        </div>
    </div>

    <div class="stats-floating-grid">
        <div class="stat-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon-wrapper">
                <i data-lucide="hash"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Fichas Activas</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #3b82f6;">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Lectiva</div>
                <div class="stat-label">Etapa Actual</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.5s;">
            <div class="stat-icon-wrapper" style="background: #fdf2f8; color: #db2777;">
                <i data-lucide="calendar"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Gestión</div>
                <div class="stat-label">Programación OK</div>
            </div>
        </div>
    </div>

    <div class="table-section animate-up" style="animation-delay: 0.6s;">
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
                        <th style="width: 140px;">Número Ficha</th>
                        <th>Programa de Formación</th>
                        <th>Instructor Líder</th>
                        <th>Jornada</th>
                        <th>Coordinación</th>
                        <th style="text-align: right;">Operaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 100px 40px; color: var(--slate-500);">
                                <i data-lucide="hash" style="width: 48px; opacity: 0.1; margin-bottom: 16px;"></i>
                                <p style="font-weight: 800;">No hay fichas registradas en el sistema</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td><span class="ficha-badge"><?php echo $it['fich_numero']; ?></span></td>
                                <td>
                                    <div style="max-width: 300px; font-weight: 800; color: var(--slate-900);">
                                        <?php echo htmlspecialchars($it['prog_denominacion']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="instructor-chip">
                                        <i data-lucide="user-check" style="width: 14px; color: var(--sena-green);"></i>
                                        <?php echo htmlspecialchars($it['instructor_lider'] ?? 'No asignado'); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="jornada-tag">
                                        <?php echo htmlspecialchars($it['fich_jornada']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size: 13px; color: var(--slate-500); font-weight: 600;">
                                        <?php echo htmlspecialchars($it['coord_nombre']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>ficha/ver/<?php echo $it['fich_id']; ?>" class="btn-action btn-view" title="Ver Detalle">
                                            <i data-lucide="eye" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>ficha/editar/<?php echo $it['fich_id']; ?>" class="btn-action btn-edit" title="Editar">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>ficha/eliminar/<?php echo $it['fich_id']; ?>" 
                                           onclick="return confirm('¿Está seguro de eliminar esta ficha?')" 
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
