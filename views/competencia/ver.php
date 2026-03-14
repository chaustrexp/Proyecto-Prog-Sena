<?php
// Vista: Ver Competencia (Premium View)
$it = $registro ?? null;
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #2e7d32;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --white: #ffffff;
    }

    .premium-ver-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .ver-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 40px;
    }

    .hero-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .back-link {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        transition: color 0.2s;
    }

    .back-link:hover { color: white; }

    .hero-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .hero-title-wrap h1 {
        font-size: 36px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    .comp-badge {
        background: var(--sena-green);
        color: white;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: inline-block;
    }

    /* Info Grid */
    .info-container {
        max-width: 1000px;
        margin: -20px auto 0;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    .main-info-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .side-info-card {
        background: white;
        border-radius: 32px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
        height: min-content;
    }

    .section-label {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
        display: block;
    }

    .unit-description {
        font-size: 18px;
        font-weight: 600;
        color: var(--slate-800);
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .stat-box {
        background: #f8fafc;
        padding: 24px;
        border-radius: 20px;
        text-align: center;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 900;
        color: var(--sena-green);
        display: block;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #94a3b8;
    }

    .action-btn {
        width: 100%;
        padding: 16px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 800;
        text-decoration: none;
        margin-bottom: 12px;
    }

    .btn-primary-v { background: var(--sena-green); color: white; }
    .btn-secondary-v { background: #f1f5f9; color: var(--slate-700); }
</style>

<div class="main-content premium-ver-wrapper">
    <div class="ver-hero">
        <div class="hero-container">
            <a href="<?php echo BASE_PATH; ?>competencia" class="back-link">
                <i data-lucide="arrow-left"></i> Volver al Directorio
            </a>
            <div class="hero-header">
                <div class="hero-title-wrap">
                    <span class="comp-badge">Estándar Académico</span>
                    <h1><?php echo htmlspecialchars($it['comp_nombre_corto'] ?? 'Sin Código'); ?></h1>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 15px 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="font-size: 10px; font-weight: 800; color: #94a3b8; margin-bottom: 4px;">ID DE REGISTRO</div>
                    <div style="font-size: 18px; font-weight: 900; color: var(--sena-green);">#<?php echo str_pad($it['comp_id'], 4, '0', STR_PAD_LEFT); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="info-container">
        <!-- Main Content -->
        <div class="main-info-card">
            <span class="section-label">Unidad de Competencia (SENA)</span>
            <div class="unit-description">
                <?php echo nl2br(htmlspecialchars($it['comp_nombre_unidad_competencia'] ?? 'No se ha definido una descripción para esta unidad.')); ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 40px;">
                <div style="background: #f0fdf4; padding: 25px; border-radius: 24px; border: 1px solid #dcfce7;">
                    <i data-lucide="shield-check" style="color: var(--sena-green); margin-bottom: 15px;"></i>
                    <div style="font-size: 15px; font-weight: 800; color: #166534;">Validez Institucional</div>
                    <div style="font-size: 13px; color: #166534; opacity: 0.8;">Este estándar cumple con los requisitos del Marco Nacional de Cualificaciones.</div>
                </div>
                <div style="background: #eff6ff; padding: 25px; border-radius: 24px; border: 1px solid #dbeafe;">
                    <i data-lucide="trending-up" style="color: #3b82f6; margin-bottom: 15px;"></i>
                    <div style="font-size: 15px; font-weight: 800; color: #1e40af;">Nivel de Complejidad</div>
                    <div style="font-size: 13px; color: #1e40af; opacity: 0.8;">Asignado a programas de nivel Técnico y Tecnólogo según diseño curricular.</div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="side-info-card">
            <span class="section-label">Especificaciones Típicas</span>
            
            <div class="stat-box" style="margin-bottom: 25px;">
                <span class="stat-value"><?php echo $it['comp_horas'] ?? '0'; ?></span>
                <span class="stat-label">Horas Certificadas</span>
            </div>

            <div style="padding: 20px 0; border-top: 1px solid #f1f5f9; margin-bottom: 25px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                    <div style="width: 8px; height: 8px; background: var(--sena-green); border-radius: 50%;"></div>
                    <span style="font-size: 13px; font-weight: 700; color: var(--slate-700);">Código Único: <?php echo htmlspecialchars($it['comp_nombre_corto']); ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 8px; height: 8px; background: #3b82f6; border-radius: 50%;"></div>
                    <span style="font-size: 13px; font-weight: 700; color: var(--slate-700);">Créditos Estimados: <?php echo round(($it['comp_horas'] ?? 0) / 48, 1); ?></span>
                </div>
            </div>

            <a href="<?php echo BASE_PATH; ?>competencia/editar/<?php echo $it['comp_id']; ?>" class="action-btn btn-primary-v">
                <i data-lucide="edit-3" style="width: 18px;"></i> Editar Estándar
            </a>
            <a href="<?php echo BASE_PATH; ?>competencia" class="action-btn btn-secondary-v">
                <i data-lucide="chevron-left" style="width: 18px;"></i> Salir
            </a>
        </div>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
