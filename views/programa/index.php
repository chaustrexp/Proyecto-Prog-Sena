<?php
// Vista de index programa (Vista Administrativa Premium)
$registros = $registros ?? [];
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
        color: white !important;
    }

    .hero-title-group p {
        font-size: 16px;
        opacity: 0.9;
        margin-top: 8px;
        color: rgba(255,255,255,0.9) !important;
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
        transition: all 0.3s ease;
        font-size: 15px;
    }

    .btn-hero-add:hover {
        transform: translateY(-3px);
        background: #f8fafc;
    }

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

    /* Table */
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
        padding: 20px 24px;
        font-size: 15px;
        color: var(--slate-700);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .prog-type-pill {
        display: inline-flex;
        padding: 4px 12px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pill-tecnologo { background: #eff6ff; color: #2563eb; }
    .pill-tecnico { background: #f0fdf4; color: var(--sena-green); }
    .pill-otro { background: #f1f5f9; color: var(--slate-500); }

    .action-group-premium {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-action {
        width: 38px;
        height: 38px;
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
    <div class="list-hero fade-in">
        <div class="hero-content-wrapper">
            <div class="hero-title-group animate-up" style="animation-delay: 0.1s;">
                <h1>Programas de Formación</h1>
                <p>Currículo institucional y oferta académica del centro.</p>
                <div class="glass-premium" style="margin-top: 24px; padding: 12px 24px; border-radius: 100px; display: flex; align-items: center; gap: 12px; max-width: 400px;">
                    <i data-lucide="search" style="width: 18px; opacity: 0.6;"></i>
                    <input type="text" placeholder="Buscar por denominación o código..." style="background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 14px; font-weight: 500;">
                </div>
            </div>
            <div class="hero-actions animate-up" style="animation-delay: 0.2s;">
                <a href="<?php echo BASE_PATH; ?>programa/create" class="btn-hero-add">
                    <i data-lucide="plus-circle"></i>
                    Nuevo Programa
                </a>
            </div>
        </div>
    </div>

    <div class="stats-floating-grid">
        <div class="stat-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon-wrapper">
                <i data-lucide="book-open"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?php echo count($registros); ?></div>
                <div class="stat-label">Total Programas</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon-wrapper" style="background: #eff6ff; color: #2563eb;">
                <i data-lucide="graduation-cap"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">Activos</div>
                <div class="stat-label">Oferta Vigente</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.5s;">
            <div class="stat-icon-wrapper" style="background: #fdf2f8; color: #db2777;">
                <i data-lucide="award"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">SENA</div>
                <div class="stat-label">Calidad Certificada</div>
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

        <div class="premium-table-wrapper">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Código</th>
                        <th>Denominación del Programa</th>
                        <th>Nivel / Tipo</th>
                        <th>Fichas Asociadas</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 80px 40px;">
                                <i data-lucide="book" style="width: 48px; opacity: 0.1; margin-bottom: 16px;"></i>
                                <p style="font-weight: 800; color: var(--slate-500);">No se encontraron programas registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registros as $it): ?>
                            <tr>
                                <td><span style="font-weight: 800; color: var(--slate-900);">#<?php echo $it['prog_codigo']; ?></span></td>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-weight: 800; color: var(--slate-900); font-size: 16px;">
                                            <?php echo htmlspecialchars($it['prog_denominacion']); ?>
                                        </span>
                                        <span style="font-size: 12px; color: var(--slate-500); font-weight: 600;">
                                            <?php echo htmlspecialchars($it['titpro_nombre']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $pillClass = 'pill-otro';
                                    if (stripos($it['prog_tipo'], 'tecnólogo') !== false) $pillClass = 'pill-tecnologo';
                                    if (stripos($it['prog_tipo'], 'técnico') !== false) $pillClass = 'pill-tecnico';
                                    ?>
                                    <span class="prog-type-pill <?php echo $pillClass; ?>">
                                        <?php echo htmlspecialchars($it['prog_tipo']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="max-width: 250px; font-size: 13px; color: var(--slate-500);">
                                        <?php echo !empty($it['fichas_numeros']) ? htmlspecialchars($it['fichas_numeros']) : '<span style="opacity: 0.5;">Sin fichas</span>'; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-group-premium">
                                        <a href="<?php echo BASE_PATH; ?>programa/show/<?php echo $it['prog_codigo']; ?>" class="btn-action btn-view">
                                            <i data-lucide="eye" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>programa/edit/<?php echo $it['prog_codigo']; ?>" class="btn-action btn-edit">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </a>
                                        <a href="<?php echo BASE_PATH; ?>programa/delete/<?php echo $it['prog_codigo']; ?>" 
                                           onclick="return confirm('¿Eliminar este programa?')" class="btn-action btn-del">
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
