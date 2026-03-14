<?php
// Vista de detalle centro_formacion (Vista Administrativa Premium)
// Los datos vienen del controlador: $data['registro']
$it = $data['registro'] ?? null;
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

    .profile-hero::after {
        content: '';
        position: absolute;
        top: -10%;
        right: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(57, 169, 0, 0.15) 0%, transparent 70%);
        border-radius: 50%;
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

    .center-logo-box {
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

    .hero-info-text .center-badge {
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

    /* Detail Groups */
    .detail-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 700;
        color: var(--slate-800);
    }

    /* Actions Sidebar */
    .sidebar-actions {
        display: flex;
        flex-direction: column;
        gap: 20px;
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
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
    }

    .btn-edit-main {
        background: var(--sena-green);
        color: white;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
    }

    .btn-edit-main:hover {
        background: var(--sena-dark-green);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(57, 169, 0, 0.3);
    }

    .btn-back-list {
        background: #f1f5f9;
        color: var(--slate-600);
    }

    .btn-back-list:hover {
        background: #e2e8f0;
        color: var(--slate-800);
    }

    /* Status Indicator */
    .status-monitor {
        background: #f8fafc;
        padding: 24px;
        border-radius: 24px;
        border: 1px solid #eef2f6;
    }

    .monitor-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .monitor-item:last-child { border-bottom: none; }

    @media (max-width: 1024px) {
        .profile-content-grid { grid-template-columns: 1fr; }
        .hero-container { flex-direction: column; text-align: center; }
        .hero-identity { flex-direction: column; }
    }
</style>

<div class="main-content premium-profile-wrapper">
    <!-- Breadcrumbs -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700;">
        <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <a href="<?php echo BASE_PATH; ?>centro_formacion" style="color: var(--slate-400); text-decoration: none;">Centros</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <span style="color: var(--sena-green);">#<?php echo $it['cent_id']; ?> Detalles</span>
    </div>

    <!-- Hero Header -->
    <div class="profile-hero">
        <div class="hero-container">
            <div class="hero-identity">
                <div class="center-logo-box">
                    <i data-lucide="building-2"></i>
                </div>
                <div class="hero-info-text">
                    <h1><?php echo htmlspecialchars($it['cent_nombre']); ?></h1>
                    <span class="center-badge">Infraestructura Académica</span>
                </div>
            </div>
            <div class="hero-actions-desktop">
                <a href="<?php echo BASE_PATH; ?>centro_formacion/editar/<?php echo $it['cent_id']; ?>" class="btn-action-premium btn-edit-main" style="padding: 14px 28px; font-size: 14px;">
                    <i data-lucide="edit-3"></i>
                    Editar Información
                </a>
            </div>
        </div>
    </div>

    <div class="profile-content-grid">
        <!-- Columna Principal -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Información General -->
            <div class="premium-card">
                <div class="card-section-title">
                    <i data-lucide="info"></i>
                    Datos Generales del Centro
                </div>
                <div class="detail-list">
                    <div class="detail-item">
                        <span class="detail-label">Nombre Oficial</span>
                        <span class="detail-value"><?php echo htmlspecialchars($it['cent_nombre']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Código del Centro (ID)</span>
                        <span class="detail-value">#<?php echo htmlspecialchars($it['cent_id']); ?></span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Correo Administrativo</span>
                        <span class="detail-value" style="color: var(--sena-green);"><?php echo htmlspecialchars($it['correo'] ?? 'No registrado'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Información Técnica (Placeholder/Future Fields) -->
            <div class="premium-card" style="opacity: 0.8;">
                <div class="card-section-title">
                    <i data-lucide="activity"></i>
                    Capacidad y Recursos
                </div>
                <p style="color: var(--slate-500); font-size: 14px; margin: 0;">
                    El centro cuenta actualmente con sus capacidades de gestión habilitadas para coordinaciones, ambientes y sedes asociadas.
                </p>
                <div style="margin-top: 24px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; text-align: center;">
                        <span style="display: block; font-size: 20px; font-weight: 800; color: var(--slate-800);">Habilitado</span>
                        <span style="font-size: 10px; color: var(--slate-400); text-transform: uppercase;">Estado Sede</span>
                    </div>
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; text-align: center;">
                        <span style="display: block; font-size: 20px; font-weight: 800; color: var(--slate-800);">Full</span>
                        <span style="font-size: 10px; color: var(--slate-400); text-transform: uppercase;">Sincronización</span>
                    </div>
                    <div style="background: #f8fafc; padding: 16px; border-radius: 16px; text-align: center;">
                        <span style="display: block; font-size: 20px; font-weight: 800; color: var(--slate-800);">SI</span>
                        <span style="font-size: 10px; color: var(--slate-400); text-transform: uppercase;">Acceso Admin</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barra Lateral -->
        <div class="sidebar-actions">
            <!-- Estado de Seguridad -->
            <div class="premium-card" style="padding: 24px;">
                <h3 style="font-size: 15px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="shield-check" style="width: 18px; color: var(--sena-green);"></i>
                    Seguridad y Acceso
                </h3>
                <div class="status-monitor">
                    <div class="monitor-item">
                        <span style="font-size: 12px; color: var(--slate-500); font-weight: 600;">Estado de Cuenta</span>
                        <span style="font-size: 12px; font-weight: 800; color: #166534; background: #dcfce7; padding: 2px 8px; border-radius: 6px;">
                            <?php echo $it['estado'] ?? 'ACTIVO'; ?>
                        </span>
                    </div>
                    <div class="monitor-item">
                        <span style="font-size: 12px; color: var(--slate-500); font-weight: 600;">Último Acceso</span>
                        <span style="font-size: 12px; font-weight: 700; color: var(--slate-700);">
                            <?php echo $it['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($it['ultimo_acceso'])) : 'Nunca'; ?>
                        </span>
                    </div>
                </div>
                <div style="margin-top: 24px;">
                    <a href="<?php echo BASE_PATH; ?>centro_formacion/index" class="btn-action-premium btn-back-list">
                        <i data-lucide="arrow-left"></i>
                        Volver al Listado
                    </a>
                </div>
            </div>

            <!-- Ayuda Administrador -->
            <div style="background: linear-gradient(135deg, #39A900 0%, #007832 100%); color: white; padding: 32px; border-radius: 32px; box-shadow: 0 10px 30px rgba(57, 169, 0, 0.2);">
                <h4 style="font-size: 18px; font-weight: 900; margin: 0 0 12px;">Gestión de Centro</h4>
                <p style="font-size: 13px; opacity: 0.9; line-height: 1.6; margin: 0;">
                    Como administrador, usted puede modificar las credenciales y el estado de este centro para controlar el acceso a la plataforma.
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
