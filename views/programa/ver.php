<?php
// Vista de detalle programa (Vista Administrativa Premium)
$it = $registro ?? null;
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

    /* Container */
    .premium-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .hero-premium {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 80px 40px;
        color: white;
        border-radius: 0 0 60px 60px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .hero-identity {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .icon-box-premium {
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: var(--sena-green);
    }

    .hero-info-text h1 {
        font-size: 42px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: #ffffff !important;
    }

    .hero-info-text .prog-badge {
        display: inline-flex;
        background: var(--sena-green);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 12px;
    }

    /* Content Layout */
    .profile-content-grid {
        max-width: 1200px;
        margin: -40px auto 0;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .card-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 32px;
    }

    .card-section-title i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 8px;
        border-radius: 12px;
    }

    .detail-item {
        margin-bottom: 24px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--slate-800);
    }

    /* Sidebar Actions */
    .btn-action-premium {
        width: 100%;
        padding: 18px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-edit { background: var(--sena-green); color: white; }
    .btn-edit:hover { background: var(--sena-dark-green); transform: translateY(-3px); }

    .btn-back { background: #f1f5f9; color: var(--slate-600); }
    .btn-back:hover { background: #e2e8f0; }
</style>

<div class="main-content premium-profile-wrapper">
    <!-- Hero Header -->
    <div class="profile-hero">
        <div class="hero-container">
            <div class="hero-identity">
                <div class="icon-box-premium">
                    <i data-lucide="book-open"></i>
                </div>
                <div class="hero-info-text">
                    <h1><?php echo htmlspecialchars($it['prog_denominacion']); ?></h1>
                    <span class="prog-badge">Programa de Formación</span>
                </div>
            </div>
            <div class="hero-actions-desktop">
                <a href="<?php echo BASE_PATH; ?>programa" class="btn-action-premium btn-back" style="padding: 12px 24px; font-size: 13px;">
                    <i data-lucide="arrow-left"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <div class="profile-content-grid">
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="premium-card">
                <div class="card-section-title">
                    <i data-lucide="info"></i>
                    Información Curricular
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px;">
                    <div class="detail-item">
                        <span class="detail-label">Código del Programa</span>
                        <span class="detail-value" style="color: var(--sena-green);">#<?php echo htmlspecialchars($it['prog_codigo']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Nivel de Formación</span>
                        <span class="detail-value"><?php echo htmlspecialchars($it['prog_tipo']); ?></span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Denominación Oficial</span>
                        <span class="detail-value"><?php echo htmlspecialchars($it['prog_denominacion']); ?></span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Título que Otorga</span>
                        <span class="detail-value" style="color: var(--slate-600); font-style: italic;">
                            <?php echo htmlspecialchars($it['titpro_nombre']); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="premium-card" style="opacity: 0.8;">
                <div class="card-section-title">
                    <i data-lucide="award"></i>
                    Certificación de Calidad
                </div>
                <p style="color: var(--slate-500); font-size: 14px; margin: 0; line-height: 1.6;">
                    Este programa de formación cumple con los estándares institucionales de calidad educativa del SENA y está habilitado para la creación de nuevas fichas de formación.
                </p>
            </div>
        </div>

        <div class="sidebar-actions">
            <div class="premium-card" style="padding: 24px;">
                <h3 style="font-size: 15px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px;">Acciones Admin</h3>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <a href="<?php echo BASE_PATH; ?>programa/edit/<?php echo $it['prog_codigo']; ?>" class="btn-action-premium btn-edit">
                        <i data-lucide="edit-3"></i> Editar Programa
                    </a>
                </div>
            </div>

            <div style="background: linear-gradient(135deg, #39A900 0%, #007832 100%); color: white; padding: 32px; border-radius: 32px; box-shadow: 0 10px 30px rgba(57, 169, 0, 0.2);">
                <h4 style="font-size: 18px; font-weight: 900; margin: 0 0 12px;">Gestión Académica</h4>
                <p style="font-size: 13px; opacity: 0.9; line-height: 1.6; margin: 0;">
                    Como administrador, usted puede actualizar la denominación y el tipo de este programa para alinearlo con los nuevos lineamientos del diseño curricular.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
