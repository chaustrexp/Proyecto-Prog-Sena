<?php
/**
 * Vista Premium: Detalles del Instructor (Vista Administrativa)
 * Rediseño con estética moderna, glassmorphism y micro-animaciones.
 */
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #2e7d32; /* Un verde más profundo pero vibrante */
        --glass-bg: rgba(255, 255, 255, 0.8);
        --slate-900: #1a202c;
        --slate-800: #2d3748;
        --slate-700: #4a5568;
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
        border-radius: 32px;
        padding: 60px 40px;
        margin: 20px auto 40px;
        max-width: 1200px;
        box-shadow: 0 20px 50px rgba(57, 169, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 40px;
        overflow: hidden;
    }

    .hero-name {
        font-size: 52px;
        font-weight: 950;
        margin: 0 0 8px;
        letter-spacing: -2px;
        line-height: 1;
        text-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .instructor-hero::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        z-index: 1;
    }

    .hero-avatar-wrapper {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    .hero-avatar {
        width: 180px;
        height: 180px;
        border-radius: 40px;
        background: var(--sena-green);
        padding: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 4px solid rgba(255, 255, 255, 0.3);
        transform: rotate(-3deg);
        transition: transform 0.3s ease;
    }

    .instructor-hero:hover .hero-avatar {
        transform: rotate(0deg) scale(1.05);
    }

    .hero-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 34px;
    }

    .hero-info {
        position: relative;
        z-index: 2;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 16px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        border-radius: 100px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 16px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .hero-name {
        font-size: 48px;
        font-weight: 900;
        margin: 0 0 12px;
        letter-spacing: -2px;
        line-height: 1;
        color: #ffffff !important; /* Forza el color blanco para legibilidad */
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .hero-location {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 18px;
        opacity: 0.9;
    }

    /* Content Grid */
    .profile-grid-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
        padding-bottom: 60px;
    }

    /* Cards Estilizadas */
    .detail-card {
        background: white;
        border-radius: 24px;
        padding: 32px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .detail-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .card-title-premium {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 28px;
    }

    .card-title-premium i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 10px;
        border-radius: 12px;
    }

    /* Grid de Información */
    .info-list-premium {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .info-item-premium {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .info-item-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-400);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-item-value {
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        background: #f8fafc;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .info-item-premium:hover .info-item-value {
        border-color: var(--sena-green);
        background: white;
    }

    .status-active-pill {
        background: #dcfce7;
        color: #166534;
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Sidebar de Acciones */
    .actions-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .action-btn-premium {
        width: 100%;
        padding: 18px;
        border-radius: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 15px;
    }

    .btn-edit-main {
        background: var(--sena-green);
        color: white;
        box-shadow: 0 10px 20px rgba(57, 169, 0, 0.2);
    }

    .btn-edit-main:hover {
        background: var(--sena-dark-green);
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(57, 169, 0, 0.3);
    }

    .btn-back-main {
        background: #f1f5f9;
        color: var(--slate-600);
        border: 1px solid #e2e8f0;
    }

    .btn-back-main:hover {
        background: #e2e8f0;
        color: var(--slate-800);
    }

    /* Responsividad */
    @media (max-width: 1024px) {
        .profile-grid-container { grid-template-columns: 1fr; }
        .instructor-hero { flex-direction: column; text-align: center; }
        .hero-location { justify-content: center; }
        .info-list-premium { grid-template-columns: 1fr; }
    }
</style>

<div class="main-content sena-enhanced-theme premium-profile-header">
    <div class="container-fluid">
        <!-- Breadcrumbs Modernos -->
        <nav style="margin-bottom: 20px; max-width: 1200px; margin: 0 auto 20px;">
            <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600;">
                <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
                <span style="color: var(--slate-400);">/</span>
                <a href="<?php echo BASE_PATH; ?>instructor" style="color: var(--slate-400); text-decoration: none;">Instructores</a>
                <span style="color: var(--slate-400);">/</span>
                <span style="color: var(--sena-green);">Detalle del Instructor</span>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="hero-premium instructor-hero">
            <div class="hero-avatar-wrapper">
                <div class="hero-avatar">
                    <img src="<?php echo BASE_PATH; ?>assets/images/foto-perfil.jpg" alt="Avatar">
                </div>
            </div>
            
            <div class="hero-info">
                <div class="hero-badge">
                    <i data-lucide="award" style="width: 16px; height: 16px; margin-right: 6px;"></i>
                    Instructor de Centro
                </div>
                <h1 class="hero-name"><?php echo htmlspecialchars($registro['inst_nombres'] . ' ' . $registro['inst_apellidos']); ?></h1>
                <div class="hero-location">
                    <i data-lucide="map-pin" style="width: 18px; height: 18px;"></i>
                    <?php echo htmlspecialchars($registro['cent_nombre']); ?>
                </div>
                
                <div style="margin-top: 24px; display: flex; gap: 20px;">
                    <div style="text-align: left;">
                        <span style="display: block; font-size: 11px; text-transform: uppercase; font-weight: 800; opacity: 0.7;">Identificación</span>
                        <span style="font-size: 18px; font-weight: 700;">ID: <?php echo htmlspecialchars($id_instructor); ?></span>
                    </div>
                    <div style="width: 1px; background: rgba(255, 255, 255, 0.2);"></div>
                    <div style="text-align: left;">
                        <span style="display: block; font-size: 11px; text-transform: uppercase; font-weight: 800; opacity: 0.7;">Estado</span>
                        <div class="status-active-pill" style="margin-top: 4px;">
                            <span style="width: 8px; height: 8px; background: #16a34a; border-radius: 50%;"></span>
                            Activo
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-grid-container">
            <!-- Columna Izquierda: Detalles -->
            <div class="profile-main-content">
                <div class="detail-card">
                    <div class="card-title-premium">
                        <i data-lucide="user"></i>
                        Información Detallada
                    </div>
                    
                    <div class="info-list-premium">
                        <div class="info-item-premium">
                            <label class="info-item-label">Nombres Completos</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($registro['inst_nombres']); ?></span>
                        </div>
                        <div class="info-item-premium">
                            <label class="info-item-label">Apellidos Completos</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($registro['inst_apellidos']); ?></span>
                        </div>
                        <div class="info-item-premium">
                            <label class="info-item-label">Correo Personal / Contacto</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($registro['inst_correo']); ?></span>
                        </div>
                        <div class="info-item-premium">
                            <label class="info-item-label">Número de Teléfono</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($registro['inst_telefono'] ?: 'No registrado'); ?></span>
                        </div>
                        <div class="info-item-premium" style="grid-column: span 2;">
                            <label class="info-item-label">Centro de Formación Profesional</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($registro['cent_nombre']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="detail-card" style="margin-top: 30px;">
                    <div class="card-title-premium">
                        <i data-lucide="shield-check"></i>
                        Seguridad y Acceso
                    </div>
                    <div class="info-list-premium">
                        <div class="info-item-premium">
                            <label class="info-item-label">Nombre de Usuario / Email Institucional</label>
                            <span class="info-item-value"><?php echo htmlspecialchars($usuario['email'] ?? $registro['inst_correo']); ?></span>
                        </div>
                        <div class="info-item-premium">
                            <label class="info-item-label">Nivel de Acceso</label>
                            <span class="info-item-value">Instructor</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Acciones Rápidas -->
            <div class="actions-sidebar">
                <div class="detail-card" style="padding: 24px;">
                    <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px;">Acciones de Gestión</h3>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <a href="<?php echo BASE_PATH; ?>instructor/editar?id=<?php echo $registro['inst_id']; ?>" class="action-btn-premium btn-edit-main">
                            <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i>
                            Editar Instructor
                        </a>
                        <a href="<?php echo BASE_PATH; ?>instructor" class="action-btn-premium btn-back-main">
                            <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                            Volver al Listado
                        </a>
                    </div>
                </div>

                <!-- Tarjeta Decorativa / Informativa -->
                <div style="background: #1a202c; border-radius: 24px; padding: 32px; color: #ffffff !important; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="position: relative; z-index: 2;">
                        <h4 style="font-size: 18px; font-weight: 800; margin: 0 0 12px; color: #ffffff !important;">Centro Asociado</h4>
                        <p style="font-size: 14px; opacity: 0.9; margin-bottom: 24px; line-height: 1.6; color: rgba(255,255,255,0.8) !important;">
                            Este instructor pertenece al centro técnico especificado. Puede consultar su agenda desde el calendario general.
                        </p>
                        <div style="width: 40px; height: 4px; background: var(--sena-green); border-radius: 2px;"></div>
                    </div>
                    <i data-lucide="building" style="position: absolute; right: -20px; bottom: -20px; width: 120px; height: 120px; opacity: 0.1; transform: rotate(-15deg);"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

