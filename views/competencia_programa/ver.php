<?php
// Vista: Detalle de Vinculación Curricular (Premium View)
$it = $registro ?? null;
$valid = isset($it['programa_nombre']) && isset($it['competencia_nombre']);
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

    .premium-ver-mapping-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .ver-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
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

    .hero-title-wrap h1 {
        font-size: 36px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    .mapping-badge {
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

    /* Content Grid */
    .info-container {
        max-width: 1000px;
        margin: -20px auto 0;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    .main-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .side-card {
        background: white;
        border-radius: 32px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
        height: min-content;
    }

    .detail-item {
        margin-bottom: 30px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }

    .entity-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 20px;
        border: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .icon-circle {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
    }

    .entity-text strong { display: block; font-size: 16px; color: var(--slate-800); }
    .entity-text span { font-size: 13px; color: var(--slate-500); font-weight: 600; }

    .btn-action {
        width: 100%;
        padding: 18px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-weight: 800;
        text-decoration: none;
        margin-bottom: 12px;
        transition: all 0.3s;
    }

    .btn-edit-v { background: var(--sena-green); color: white; box-shadow: 0 10px 20px rgba(57, 169, 0, 0.2); }
    .btn-edit-v:hover { transform: translateY(-3px); background: var(--sena-dark-green); }

    .btn-back-v { background: #f1f5f9; color: var(--slate-600); }
    .btn-back-v:hover { background: #e2e8f0; }
</style>

<div class="main-content premium-ver-mapping-wrapper">
    <div class="ver-hero">
        <div class="hero-container">
            <a href="<?php echo BASE_PATH; ?>competencia_programa" class="back-link">
                <i data-lucide="arrow-left"></i> Estructura Curricular
            </a>
            <div class="hero-title-wrap">
                <span class="mapping-badge">Vinculación Curricular</span>
                <h1>Detalle de la Relación</h1>
            </div>
        </div>
    </div>

    <div class="info-container">
        <?php if ($valid): ?>
            <div class="main-card">
                <div class="detail-item">
                    <span class="detail-label">Programa Vinculado</span>
                    <div class="entity-box">
                        <div class="icon-circle" style="background: #eff6ff; color: #3b82f6;">
                            <i data-lucide="graduation-cap"></i>
                        </div>
                        <div class="entity-text">
                            <strong><?php echo htmlspecialchars($it['programa_nombre']); ?></strong>
                            <span>Código: <?php echo htmlspecialchars($it['PROGRAMA_prog_codigo'] ?? 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: center; margin: -10px 0 20px;">
                    <i data-lucide="link" style="color: #cbd5e1; width: 20px;"></i>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Competencia Asociada</span>
                    <div class="entity-box">
                        <div class="icon-circle" style="background: #f0fdf4; color: var(--sena-green);">
                            <i data-lucide="target"></i>
                        </div>
                        <div class="entity-text">
                            <strong><?php echo htmlspecialchars($it['competencia_nombre']); ?></strong>
                            <span>Referencia: <?php echo htmlspecialchars($it['COMPETENCIA_comp_id'] ?? 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div style="background: #f8fafc; padding: 20px; border-radius: 20px; border: 1px solid #f1f5f9;">
                        <span class="detail-label">Carga Horaria</span>
                        <div style="font-size: 24px; font-weight: 900; color: var(--slate-800);">
                            <?php echo $it['horas'] ?? '0'; ?> <small style="font-size: 14px; color: #94a3b8;">Horas</small>
                        </div>
                    </div>
                    <div style="background: #f8fafc; padding: 20px; border-radius: 20px; border: 1px solid #f1f5f9;">
                        <span class="detail-label">Fecha Registro</span>
                        <div style="font-size: 16px; font-weight: 800; color: var(--slate-800); margin-top: 8px;">
                            <?php echo isset($it['created_at']) ? date('M d, Y', strtotime($it['created_at'])) : 'N/A'; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="side-card">
                <span class="detail-label">Acciones de Registro</span>
                <a href="<?php echo BASE_PATH; ?>competencia_programa/editar/<?php echo $it['id']; ?>" class="btn-action btn-edit-v">
                    <i data-lucide="edit-3"></i> Editar Vinculación
                </a>
                <a href="<?php echo BASE_PATH; ?>competencia_programa" class="btn-action btn-back-v">
                    <i data-lucide="chevron-left"></i> Volver al Listado
                </a>
                
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
                    <h4 style="font-size: 14px; font-weight: 800; color: var(--slate-800); margin-bottom: 12px;">Estado Curricular</h4>
                    <div style="display: flex; align-items: center; gap: 10px; color: #059669; font-weight: 700; font-size: 13px;">
                        <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></div>
                        Activo en Malla
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="main-card" style="grid-column: span 2; text-align: center; padding: 80px;">
                <i data-lucide="alert-triangle" style="width: 64px; height: 64px; color: #f59e0b; margin-bottom: 24px;"></i>
                <h2 style="font-size: 24px; font-weight: 900; color: var(--slate-800);">Registro no localizado</h2>
                <p style="color: #94a3b8; font-weight: 600; margin-bottom: 30px;">La vinculación solicitada no existe o ha sido removida del sistema.</p>
                <a href="<?php echo BASE_PATH; ?>competencia_programa" class="btn-action btn-back-v" style="display: inline-flex; width: auto; padding: 18px 40px;">
                    Regresar al Inicio
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
