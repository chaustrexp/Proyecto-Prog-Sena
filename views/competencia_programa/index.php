<?php
// Vista: Competencias por Programa (Premium Mapping View)
$registros = $registros ?? [];
$totalRelaciones = $totalRelaciones ?? count($registros);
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

    .premium-mapping-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .mapping-hero {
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

    .btn-create-mapping {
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

    .btn-create-mapping:hover {
        background: white;
        color: var(--sena-dark-green);
        transform: translateY(-3px);
    }

    /* Stats */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin: -30px 40px 30px;
        position: relative;
        z-index: 10;
    }

    .stat-premium-card {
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

    .stat-icon {
        width: 48px; height: 48px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 14px;
        background: #f8fafc;
        color: var(--sena-green);
    }

    /* Filters */
    .filter-bar {
        margin: 0 40px 30px;
        background: white;
        padding: 20px;
        border-radius: 24px;
        border: 1px solid #eef2f6;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .filter-group { display: flex; flex-direction: column; gap: 8px; }
    .filter-label { font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; }
    .filter-select {
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        padding: 12px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        color: var(--slate-800);
        outline: none;
    }

    /* Table */
    .table-container {
        margin: 0 40px;
        background: white;
        border-radius: 32px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .mapping-table { width: 100%; border-collapse: collapse; }
    .mapping-table th {
        background: #f8fafc;
        padding: 20px 24px;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .mapping-table td {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .comp-pill {
        background: #f0fdf4;
        color: var(--sena-green);
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 12px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .prog-pill {
        background: #eff6ff;
        color: #3b82f6;
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 12px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .entity-name { font-weight: 700; color: var(--slate-800); font-size: 14px; }
    .entity-id { font-size: 11px; color: #94a3b8; font-weight: 600; }

    .btn-delete-mapping {
        width: 38px; height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center; justify-content: center;
        color: #94a3b8;
        background: white;
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
    }

    .btn-delete-mapping:hover { background: #fef2f2; color: #ef4444; border-color: #fecaca; }

    .connector-icon { color: #cbd5e1; margin: 0 10px; }
</style>

<div class="main-content premium-mapping-wrapper">
    <div class="mapping-hero fade-in">
        <div class="hero-info animate-up" style="animation-delay: 0.1s;">
            <h1>Estructura Curricular</h1>
            <p>Vinculación de estándares de competencia con programas de formación académica.</p>
        </div>
        <div class="animate-up" style="animation-delay: 0.2s;">
            <a href="<?php echo BASE_PATH; ?>competencia_programa/crear" class="btn-create-mapping">
                <i data-lucide="link"></i> Nueva Vinculación
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-premium-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon" style="background: #f0fdf4; color: var(--sena-green);"><i data-lucide="activity"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);"><?php echo $totalRelaciones; ?></div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">VINCULACIONES</div>
            </div>
        </div>
        <div class="stat-premium-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><i data-lucide="layers"></i></div>
            <div>
                <div style="font-size: 26px; font-weight: 950; color: var(--slate-800);">
                    <?php echo count(array_unique(array_column($registros, 'programa_prog_id'))); ?>
                </div>
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; letter-spacing: 0.5px;">PROGRAMAS ACTIVOS</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-bar animate-up" style="animation-delay: 0.5s;">
        <div class="filter-group">
            <label class="filter-label">Filtrar por Competencia</label>
            <select id="v-filter-comp" class="filter-select" onchange="v_applyFilters()">
                <option value="">Todas las competencias...</option>
                <?php 
                $comps = array_unique(array_column($registros, 'comp_nombre_corto'));
                sort($comps);
                foreach($comps as $c): if($c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>"><?php echo htmlspecialchars($c); ?></option>
                <?php endif; endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label class="filter-label">Filtrar por Programa</label>
            <select id="v-filter-prog" class="filter-select" onchange="v_applyFilters()">
                <option value="">Todos los programas...</option>
                <?php 
                $progs = array_unique(array_column($registros, 'prog_denominacion'));
                sort($progs);
                foreach($progs as $p): if($p): ?>
                    <option value="<?php echo htmlspecialchars($p); ?>"><?php echo htmlspecialchars($p); ?></option>
                <?php endif; endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container animate-up" style="animation-delay: 0.6s;">
        <table class="mapping-table">
            <thead>
                <tr>
                    <th>Estándar (Competencia)</th>
                    <th style="width: 50px; text-align: center;"></th>
                    <th>Destino (Programa)</th>
                    <th style="text-align: right;">Gestión</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 100px; color: #94a3b8;">
                            <i data-lucide="link-2-off" style="width: 48px; height: 48px; margin-bottom: 20px;"></i>
                            <div style="font-weight: 800;">No existen vinculaciones curriculares</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registros as $it): ?>
                        <tr class="mapping-row" 
                            data-comp="<?php echo htmlspecialchars($it['comp_nombre_corto'] ?? ''); ?>" 
                            data-prog="<?php echo htmlspecialchars($it['prog_denominacion'] ?? ''); ?>">
                            <td>
                                <span class="comp-pill"><?php echo htmlspecialchars($it['comp_nombre_corto'] ?? 'N/A'); ?></span>
                                <div class="entity-name"><?php echo htmlspecialchars($it['comp_nombre_unidad_competencia'] ?? ''); ?></div>
                                <div class="entity-id">ID: <?php echo $it['competencia_comp_id']; ?></div>
                            </td>
                            <td style="text-align: center;">
                                <i data-lucide="arrow-right" class="connector-icon"></i>
                            </td>
                            <td>
                                <span class="prog-pill"><?php echo htmlspecialchars($it['programa_prog_id'] ?? 'N/A'); ?></span>
                                <div class="entity-name"><?php echo htmlspecialchars($it['prog_denominacion'] ?? ''); ?></div>
                                <div class="entity-id">PROGRAMA ID: <?php echo $it['programa_prog_id']; ?></div>
                            </td>
                            <td style="text-align: right;">
                                <a href="javascript:void(0)" 
                                   onclick="v_confirmUnlink('<?php echo $it['programa_prog_id']; ?>', '<?php echo $it['competencia_comp_id']; ?>')" 
                                   class="btn-delete-mapping" title="Desvincular">
                                    <i data-lucide="unlink-2" style="width: 16px;"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function v_applyFilters() {
        const compVal = document.getElementById('v-filter-comp').value;
        const progVal = document.getElementById('v-filter-prog').value;
        const rows = document.querySelectorAll('.mapping-row');

        rows.forEach(row => {
            const rowComp = row.dataset.comp;
            const rowProg = row.dataset.prog;
            
            const matchComp = !compVal || rowComp === compVal;
            const matchProg = !progVal || rowProg === progVal;
            
            row.style.display = (matchComp && matchProg) ? '' : 'none';
        });
    }

    function v_confirmUnlink(pid, cid) {
        if (confirm('¿Desea eliminar esta relación curricular? Esta acción no afectará a las entidades por separado.')) {
            window.location.href = `<?php echo BASE_PATH; ?>competencia_programa/eliminar?programa_id=${pid}&competencia_id=${cid}`;
        }
    }

    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
