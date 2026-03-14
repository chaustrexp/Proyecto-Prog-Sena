<?php
// Vista de detalle coordinacion (Vista Administrativa Premium)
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
        font-size: 38px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: #ffffff !important;
    }

    .entity-label {
        display: inline-flex;
        background: var(--sena-green);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-top: 12px;
        letter-spacing: 1px;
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

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 800;
    }

    .status-activo { background: #dcfce7; color: #166534; }

    /* Button Styling */
    .btn-action-premium {
        width: 100%;
        padding: 18px;
        border-radius: 20px;
        font-weight: 800;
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
    <div class="profile-hero">
        <div class="hero-container">
            <div class="hero-identity">
                <div class="icon-box-premium">
                    <i data-lucide="shield"></i>
                </div>
                <div class="hero-info-text">
                    <h1><?php echo htmlspecialchars($it['coord_nombre']); ?></h1>
                    <span class="entity-label">Dependencia Administrativa</span>
                </div>
            </div>
            <div class="hero-actions-desktop">
                <a href="<?php echo BASE_PATH; ?>coordinacion" class="btn-action-premium btn-back" style="padding: 12px 24px; font-size: 13px;">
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
                    Información Institucional
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px;">
                    <div class="detail-item">
                        <span class="detail-label">ID de Registro</span>
                        <span class="detail-value" style="color: var(--sena-green);">#<?php echo htmlspecialchars($it['coord_id']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Estado de la Cuenta</span>
                        <span class="status-badge status-activo">
                            <i data-lucide="check-circle" style="width: 14px;"></i>
                            <?php echo htmlspecialchars($it['estado'] ?? 'Activo'); ?>
                        </span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Nombre de la Coordinación</span>
                        <span class="detail-value"><?php echo htmlspecialchars($it['coord_nombre']); ?></span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Centro de Formación</span>
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 18px; font-weight: 700; color: var(--slate-800);">
                            <i data-lucide="building" style="color: var(--slate-400);"></i>
                            <?php echo htmlspecialchars($it['cent_nombre']); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="premium-card">
                <div class="card-section-title">
                    <i data-lucide="mail"></i>
                    Credenciales de Enlace
                </div>
                <div class="detail-item">
                    <span class="detail-label">Correo Institucional</span>
                    <span class="detail-value" style="font-family: 'Monaco', monospace;"><?php echo htmlspecialchars($it['correo'] ?? 'No definido'); ?></span>
                </div>
                <div style="background: #f8fafc; padding: 20px; border-radius: 16px; font-size: 13px; color: var(--slate-500); display: flex; align-items: flex-start; gap: 12px;">
                    <i data-lucide="lock" style="width: 18px; margin-top: 2px;"></i>
                    <span>La contraseña está protegida por encriptación BCRYPT y no es visible para los administradores.</span>
                </div>
            </div>
        </div>

        <div class="sidebar-actions">
            <div class="premium-card" style="padding: 24px;">
                <h3 style="font-size: 15px; font-weight: 800; margin-bottom: 20px;">Operaciones</h3>
                <a href="<?php echo BASE_PATH; ?>coordinacion/editar/<?php echo $it['coord_id']; ?>" class="btn-action-premium btn-edit">
                    <i data-lucide="edit-3"></i> Editar Coordinación
                </a>
            </div>

            <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; padding: 32px; border-radius: 32px; margin-top: 24px;">
                <h4 style="font-size: 18px; font-weight: 900; margin-bottom: 12px;">Jerarquía SENA</h4>
                <p style="font-size: 13px; opacity: 0.8; line-height: 1.6;">
                    Las coordinaciones son los pilares de la gestión académica. Cada una supervisa múltiples programas y fichas de formación.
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
