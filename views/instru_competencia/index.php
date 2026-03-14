<?php
// Vista: Competencias de Instructores (Premium Management View)
$registros = $registros ?? [];
$totalAsignaciones = $totalAsignaciones ?? count($registros);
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

    .premium-instrucomp-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero */
    .hero-banner {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        color: white;
        border-radius: 0 0 40px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .hero-info h1 {
        font-size: 32px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    .hero-info p { color: rgba(255,255,255,0.7); margin: 8px 0 0; font-size: 15px; font-weight: 500; }

    .btn-create-assignment {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        color: white;
        padding: 16px 32px;
        border-radius: 18px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center; gap: 12px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
    }

    .btn-create-assignment:hover {
        background: white;
        color: var(--sena-dark-green);
        transform: translateY(-3px);
    }

    /* Stats Grid */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin: -30px 40px 30px;
        position: relative;
        z-index: 10;
    }

    .metric-premium-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        padding: 24px;
        border-radius: 24px;
        border: 1px solid white;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .metric-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: #f8fafc;
    }

    /* Data Table */
    .data-canvas {
        margin: 0 40px;
        background: white;
        border-radius: 32px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table th {
        background: #f8fafc;
        padding: 20px 24px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .premium-table td {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .inst-name { font-weight: 800; color: var(--slate-800); display: block; }
    .inst-role { font-size: 11px; color: #94a3b8; font-weight: 600; }

    .comp-tag {
        background: #f5f3ff;
        color: #7c3aed;
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 11px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 850;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-active { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
    .status-expired { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }

    /* Action Utils */
    .row-actions { display: flex; gap: 8px; justify-content: flex-end; }
    .action-btn {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #94a3b8;
        background: white;
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
    }
    .action-btn:hover { color: var(--sena-green); border-color: var(--sena-green); transform: translateY(-2px); }
    .action-btn.delete:hover { color: #ef4444; border-color: #fca5a5; background: #fef2f2; }
</style>

<div class="main-content premium-instrucomp-wrapper">
    <div class="hero-banner fade-in">
        <div class="hero-info animate-up" style="animation-delay: 0.1s;">
            <h1>Perfiles Profesionales</h1>
            <p>Monitoreo y asignación de competencias técnicas habilitadas para el personal instructor.</p>
        </div>
        <div class="animate-up" style="animation-delay: 0.2s;">
            <a href="<?php echo BASE_PATH; ?>instru_competencia/crear" class="btn-create-assignment">
                <i data-lucide="plus-circle"></i> Nuevo Perfil
            </a>
        </div>
    </div>

    <!-- Metricas -->
    <div class="metric-grid">
        <div class="metric-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="metric-icon" style="color: #7c3aed; background: #f5f3ff;"><i data-lucide="award"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalAsignaciones; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">COMPETENCIAS HABILITADAS</div>
            </div>
        </div>
        <div class="metric-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="metric-icon" style="color: var(--sena-green); background: #f0fdf4;"><i data-lucide="check-check"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalVigentes ?? 0; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">PERFILES VIGENTES</div>
            </div>
        </div>
        <div class="metric-premium-card animate-up" style="animation-delay: 0.5s;">
            <div class="metric-icon" style="color: #ef4444; background: #fef2f2;"><i data-lucide="alert-circle"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalVencidas ?? 0; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">POR ACTUALIZAR</div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    <?php if (isset($_SESSION['success'])): ?>
        <div style="margin: 0 40px 20px; background: #f0fdf4; color: #166534; padding: 15px 25px; border-radius: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px; border: 1px solid #dcfce7;">
            <i data-lucide="check-circle" style="width: 18px;"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <!-- Tabla -->
    <div class="data-canvas animate-up" style="animation-delay: 0.6s;">
        <table class="premium-table">
            <thead>
                <tr>
                    <th>Instructor (Talento Humano)</th>
                    <th>Estructura Curricular</th>
                    <th>Competencia Técnica</th>
                    <th style="text-align: center;">Vigencia</th>
                    <th>Estado de Habilitación</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 100px; color: #94a3b8;">
                            <i data-lucide="user-plus" style="width: 48px; height: 48px; margin-bottom: 20px;"></i>
                            <div style="font-weight: 800;">No hay perfiles técnicos definidos</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $hoy = date('Y-m-d');
                    foreach ($registros as $it): 
                        $esVigente = ($it['inscomp_vigencia'] ?? '') >= $hoy;
                    ?>
                        <tr>
                            <td>
                                <span class="inst-name"><?php echo htmlspecialchars($it['instructor_nombre'] ?? 'N/A'); ?></span>
                                <span class="inst-role">Cédula: <?php echo $it['instructor_documento'] ?? '—'; ?></span>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--slate-700); font-size: 13px;">
                                    <?php echo htmlspecialchars($it['prog_denominacion'] ?? 'Malla no definida'); ?>
                                </div>
                            </td>
                            <td>
                                <span class="comp-tag"><?php echo htmlspecialchars($it['comp_nombre_corto'] ?? 'N/A'); ?></span>
                                <div style="font-size: 12px; font-weight: 600; color: var(--slate-500);">
                                    <?php echo mb_strimwidth($it['comp_nombre_unidad_competencia'] ?? '', 0, 40, "..."); ?>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div style="font-weight: 800; color: var(--slate-800); font-size: 13px;">
                                    <?php echo isset($it['inscomp_vigencia']) ? date('d/m/Y', strtotime($it['inscomp_vigencia'])) : '—'; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($esVigente): ?>
                                    <span class="status-badge status-active"><i data-lucide="check"></i> Vigente</span>
                                <?php else: ?>
                                    <span class="status-badge status-expired"><i data-lucide="clock"></i> Vencida</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div class="row-actions">
                                    <a href="<?php echo BASE_PATH; ?>instru_competencia/ver?id=<?php echo $it['inscomp_id']; ?>" class="action-btn" title="Historial"><i data-lucide="eye" style="width: 16px;"></i></a>
                                    <a href="<?php echo BASE_PATH; ?>instru_competencia/editar?id=<?php echo $it['inscomp_id']; ?>" class="action-btn" title="Actualizar"><i data-lucide="edit-2" style="width: 16px;"></i></a>
                                    <a href="javascript:void(0)" onclick="v_confirmDrop(<?php echo $it['inscomp_id']; ?>)" class="action-btn delete" title="Remover Habilitación"><i data-lucide="trash-2" style="width: 16px;"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function v_confirmDrop(id) {
        if (confirm('¿Desea remover esta competencia del perfil técnico del instructor? Esta acción afectará la disponibilidad para futuras asignaciones.')) {
            window.location.href = `<?php echo BASE_PATH; ?>instru_competencia/eliminar?id=${id}`;
        }
    }

    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
