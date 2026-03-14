<?php
// Vista: Ver Detalle de Perfil Instructor (Premium View)
$it = $registro ?? [];
$isVigente = $vigente ?? false;
$daysLeft = isset($vigencia) ? ceil((strtotime($vigencia) - strtotime($hoy)) / 86400) : 0;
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

    .premium-profile-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .profile-hero {
        background: <?php echo (($_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '') === 'Coordinador') ? 'var(--sena-green)' : 'linear-gradient(135deg, #064e3b 0%, #39A900 100%)'; ?>;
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
    }

    .hero-main { display: flex; justify-content: space-between; align-items: flex-end; }
    .profile-title h1 { font-size: 36px; font-weight: 950; margin: 0; letter-spacing: -1.5px; }
    .profile-title p { color: #94a3b8; margin: 5px 0 0; font-size: 16px; }

    /* Layout */
    .profile-content {
        max-width: 1000px;
        margin: -20px auto 0;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 30px;
    }

    .status-ribbon {
        background: white;
        border-radius: 24px;
        padding: 24px 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #eef2f6;
        margin-bottom: 30px;
    }

    .status-icon-box {
        width: 54px; height: 54px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
    }

    .vigente-theme { background: #f0fdf4; color: var(--sena-green); }
    .vencido-theme { background: #fef2f2; color: #ef4444; }

    .card-base {
        background: white;
        border-radius: 32px;
        padding: 35px;
        border: 1px solid #eef2f6;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .sec-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 20px; display: block; }

    .detail-item { border-bottom: 1px solid #f1f5f9; padding: 20px 0; }
    .detail-item:last-child { border: none; }
    .item-label { font-size: 12px; font-weight: 700; color: #94a3b8; margin-bottom: 5px; display: block; }
    .item-value { font-size: 16px; font-weight: 700; color: var(--slate-800); }

    .btn-action-p {
        width: 100%;
        padding: 16px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        gap: 10px; font-weight: 800; text-decoration: none;
        margin-bottom: 12px;
    }
</style>

<div class="main-content premium-profile-wrapper">
    <div class="profile-hero">
        <div class="hero-container">
            <a href="<?php echo BASE_PATH; ?>instru_competencia" class="back-link">
                <i data-lucide="arrow-left"></i> Regresar al Directorio
            </a>
            <div class="hero-main">
                <div class="profile-title">
                    <p>Perfil Técnico Profesional</p>
                    <h1><?php echo htmlspecialchars($it['instructor_nombre'] ?? 'Instructor'); ?></h1>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 11px; font-weight: 800; color: #94a3b8;">DOCUMENTO ID</div>
                    <div style="font-size: 20px; font-weight: 900; color: var(--sena-green);"><?php echo $it['instructor_documento'] ?? '—'; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-content">
        <!-- Main Info -->
        <div class="main-side">
            <div class="status-ribbon">
                <div class="status-icon-box <?php echo $isVigente ? 'vigente-theme' : 'vencido-theme'; ?>">
                    <i data-lucide="<?php echo $isVigente ? 'shield-check' : 'alert-triangle'; ?>"></i>
                </div>
                <div>
                    <div style="font-size: 18px; font-weight: 900; color: var(--slate-800);">
                        <?php echo $isVigente ? 'Habilitación Vigente' : 'Habilitación Vencida'; ?>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: #64748b;">
                        <?php echo $isVigente ? "Autorizado por $daysLeft días adicionales." : "Certificación expirada hace ".abs($daysLeft)." días."; ?>
                    </div>
                </div>
            </div>

            <div class="card-base">
                <span class="sec-label">Alcance de la Competencia</span>
                <div class="detail-item">
                    <span class="item-label">Malla Curricular / Programa</span>
                    <div class="item-value" style="color: #3b82f6;"><?php echo htmlspecialchars($it['prog_denominacion'] ?? 'No definida'); ?></div>
                </div>
                <div class="detail-item">
                    <span class="item-label">Código de Estándar</span>
                    <div class="item-value" style="font-family: monospace; font-size: 18px;"><?php echo htmlspecialchars($it['comp_nombre_corto'] ?? '—'); ?></div>
                </div>
                <div class="detail-item">
                    <span class="item-label">Descripción Técnica</span>
                    <div class="item-value" style="font-weight: 500; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($it['comp_nombre_unidad_competencia'] ?? '')); ?></div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="side-info">
            <div class="card-base" style="height: min-content;">
                <span class="sec-label">Certificación Académica</span>
                
                <div style="background: #f8fafc; padding: 25px; border-radius: 20px; text-align: center; margin-bottom: 25px;">
                    <span style="font-size: 11px; font-weight: 800; color: #94a3b8; display: block; margin-bottom: 8px;">FECHA DE VENCIMIENTO</span>
                    <span style="font-size: 24px; font-weight: 950; color: var(--slate-900);"><?php echo date('d/m/Y', strtotime($it['inscomp_vigencia'])); ?></span>
                </div>

                <a href="<?php echo BASE_PATH; ?>instru_competencia/editar?id=<?php echo $it['inscomp_id']; ?>" class="btn-action-p" style="background: var(--sena-green); color: white;">
                    <i data-lucide="edit-3" style="width: 18px;"></i> Editar Perfil
                </a>
                
                <button onclick="v_confirmDrop(<?php echo $it['inscomp_id']; ?>)" class="btn-action-p" style="background: #fef2f2; color: #ef4444; border: none; cursor: pointer;">
                    <i data-lucide="trash-2" style="width: 18px;"></i> Eliminar Habilitación
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function v_confirmDrop(id) {
        if (confirm('¿Realmente desea remover esta competencia del perfil del instructor?')) {
            window.location.href = `<?php echo BASE_PATH; ?>instru_competencia/eliminar?id=${id}`;
        }
    }
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
