<?php
// Vista de index ambiente (Vista Administrativa Premium)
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

    .list-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(57, 169, 0, 0.15) 0%, transparent 70%);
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
    }

    .hero-title-group p {
        font-size: 16px;
        opacity: 0.8;
        margin-top: 8px;
        color: rgba(255,255,255,0.8) !important;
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
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 15px;
    }

    .btn-hero-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(57, 169, 0, 0.3);
        background: var(--sena-dark-green);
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
        background: #f0fdf4;
        color: var(--sena-green);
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

    .amb-code-badge {
        font-weight: 800;
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 6px 14px;
        border-radius: 10px;
        font-family: 'Monaco', 'Consolas', monospace;
        font-size: 14px;
    }

    .sede-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: var(--slate-600);
        padding: 4px 12px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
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
    }

    .btn-view { background: #f0fdf4; color: var(--sena-green); }
    .btn-view:hover { background: var(--sena-green); color: white; transform: translateY(-2px); }
    
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-edit:hover { background: #2563eb; color: white; transform: translateY(-2px); }

    .btn-delete { background: #fff1f2; color: #e11d48; }
    .btn-delete:hover { background: #e11d48; color: white; transform: translateY(-2px); }
</style>

<div class="main-content premium-list-container">
    <!-- Hero Header -->
    <div class="list-hero">
        <div class="hero-content-wrapper">
            <div class="hero-title-group">
                <h1>Ambientes</h1>
                <p>Gestión de espacios físicos y aulas de formación técnica.</p>
            </div>
            <div class="hero-actions">
                <a href="<?php echo BASE_PATH; ?>ambiente/crear" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Nuevo Ambiente
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-floating-grid">
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper">
                <i data-lucide="layout"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Espacios</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #3b82f6;">
                <i data-lucide="users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Capacidad</div>
                <div class="stat-label">Instalada OK</div>
            </div>
        </div>
        <div class="stat-premium-card">
            <div class="stat-icon-wrapper" style="background: #fff1f2; color: #e11d48;">
                <i data-lucide="monitor"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Especial</div>
                <div class="stat-label">Talleres/Labs</div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-section">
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
                        <th style="width: 150px;">Código</th>
                        <th>Nombre del Ambiente</th>
                        <th>Sede Perteneciente</th>
                        <th style="text-align: right;">Operaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 100px 40px; color: var(--slate-500);">
                                <i data-lucide="monitor" style="width: 64px; height: 64px; margin-bottom: 20px; opacity: 0.1;"></i>
                                <p style="font-size: 18px; font-weight: 800; margin: 0;">No hay ambientes registrados</p>
                                <p style="font-size: 14px; opacity: 0.7;">Comience añadiendo un aula o laboratorio al sistema.</p>
                                <a href="<?php echo BASE_PATH; ?>ambiente/crear" class="btn-hero-add" style="display: inline-flex; margin-top: 24px;">Crear Ambiente</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td>
                                    <span class="amb-code-badge"><?php echo htmlspecialchars($it['amb_id']); ?></span>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-weight: 800; color: var(--slate-900);"><?php echo htmlspecialchars($it['amb_nombre']); ?></span>
                                        <span style="font-size: 11px; color: var(--slate-500); text-transform: uppercase; font-weight: 600;">Aula de Formación</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="sede-tag">
                                        <i data-lucide="map-pin" style="width: 12px;"></i>
                                        <?php echo htmlspecialchars($it['sede_nombre']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>ambiente/ver/<?php echo $it['amb_id']; ?>" class="action-btn-premium btn-view" title="Detalles">
                                            <i data-lucide="eye" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>ambiente/editar/<?php echo $it['amb_id']; ?>" class="action-btn-premium btn-edit" title="Editar">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>ambiente/eliminar/<?php echo $it['amb_id']; ?>" 
                                           onclick="return confirm('¿Está seguro de eliminar este ambiente?')" 
                                           class="action-btn-premium btn-delete" title="Eliminar">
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
