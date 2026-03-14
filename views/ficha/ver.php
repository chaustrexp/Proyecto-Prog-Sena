<?php
// Vista de detalle ficha (Vista Administrativa Premium)
$it = $registro ?? null;
?>

<style>
    :root {
        --sena-green: #39A900;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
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
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .ficha-hero-badge {
        display: inline-flex;
        background: var(--sena-green);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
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
        display: block;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 17px;
        font-weight: 700;
        color: var(--slate-800);
    }

    /* Schedule Bar */
    .schedule-premium {
        background: #f8fafc;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border: 1px solid #f1f5f9;
    }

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
    }

    .btn-edit { background: var(--sena-green); color: white; }
    .btn-back { background: #f1f5f9; color: var(--slate-600); }
</style>

<div class="main-content premium-profile-wrapper">
    <div class="profile-hero fade-in">
        <div class="hero-container">
            <div class="hero-identity animate-up" style="animation-delay: 0.1s;">
                <div class="icon-box-premium">
                    <i data-lucide="hash"></i>
                </div>
                <div class="hero-info-text">
                    <h1>Ficha <?php echo htmlspecialchars($it['fich_numero']); ?></h1>
                    <span class="ficha-hero-badge">Cohorte Académica</span>
                </div>
            </div>
            <div class="animate-up" style="animation-delay: 0.2s;">
                <a href="<?php echo BASE_PATH; ?>ficha" class="btn-action-premium btn-back" style="width: auto; padding: 12px 24px;">
                    <i data-lucide="arrow-left"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <div class="profile-content-grid">
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="premium-card animate-up" style="animation-delay: 0.3s;">
                <div class="card-section-title">
                    <i data-lucide="book-open"></i>
                    Información del Programa
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nombre del Programa</span>
                    <span class="detail-value" style="font-size: 20px; color: var(--sena-green);"><?php echo htmlspecialchars($it['prog_denominacion']); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nivel de Formación</span>
                    <span class="detail-value"><?php echo htmlspecialchars($it['fich_jornada']); ?></span>
                </div>
            </div>

            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="card-section-title">
                    <i data-lucide="calendar"></i>
                    Cronograma de Etapa Lectiva
                </div>
                <div class="schedule-premium">
                    <div style="text-align: center;">
                        <span class="detail-label">Inicio Lectiva</span>
                        <div class="detail-value"><?php echo date('d M, Y', strtotime($it['fich_fecha_ini_lectiva'])); ?></div>
                    </div>
                    <div style="color: var(--sena-green); opacity: 0.3;">
                        <i data-lucide="arrow-right" style="width: 32px; height: 32px;"></i>
                    </div>
                    <div style="text-align: center;">
                        <span class="detail-label">Fin Lectiva</span>
                        <div class="detail-value"><?php echo date('d M, Y', strtotime($it['fich_fecha_fin_lectiva'])); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-actions">
            <div class="premium-card" style="padding: 24px;">
                <h3 style="font-size: 15px; font-weight: 800; margin-bottom: 20px;">Liderazgo y Gestión</h3>
                <div class="detail-item">
                    <span class="detail-label">Instructor Líder</span>
                    <span class="detail-value"><?php echo htmlspecialchars($it['instructor_lider'] ?? 'No asignado'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Coordinación</span>
                    <span class="detail-value" style="font-size: 14px;"><?php echo htmlspecialchars($it['coord_nombre']); ?></span>
                </div>
                
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <a href="<?php echo BASE_PATH; ?>ficha/editar/<?php echo $it['fich_id']; ?>" class="btn-action-premium btn-edit">
                    <i data-lucide="edit-3"></i> Editar Ficha
                </a>
            </div>

            <div style="background: linear-gradient(135deg, #39A900 0%, #007832 100%); color: white; padding: 32px; border-radius: 32px; margin-top: 24px;">
                <h4 style="font-size: 18px; font-weight: 900; margin-bottom: 12px;">Planificación Académica</h4>
                <p style="font-size: 13px; opacity: 0.9; line-height: 1.6;">
                    Recuerde que cualquier cambio en las fechas de etapa lectiva afectará la programación de competencias en el sistema de asignaciones.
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
