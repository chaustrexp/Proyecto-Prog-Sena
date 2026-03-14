<?php
// Vista: Gestión de Competencias (Premium Design)
$registros = $registros ?? [];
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

    .premium-list-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .list-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 50px 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 0 0 40px 40px;
        margin-bottom: 30px;
    }

    .hero-info h1 {
        font-size: 32px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1px;
    }

    .hero-info p {
        color: #94a3b8;
        margin: 5px 0 0;
        font-size: 15px;
    }

    .btn-create-competencia {
        background: var(--sena-green);
        color: white;
        padding: 14px 28px;
        border-radius: 16px;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 10px 20px rgba(57, 169, 0, 0.2);
        transition: all 0.3s ease;
    }

    .btn-create-competencia:hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
    }

    /* Filter Bar */
    .filter-canvas {
        margin: 0 40px 30px;
        background: white;
        padding: 24px;
        border-radius: 24px;
        border: 1px solid #eef2f6;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .filter-group { display: flex; flex-direction: column; gap: 8px; }
    .filter-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; }
    .filter-input {
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 600;
        color: var(--slate-800);
        outline: none;
        transition: all 0.2s;
    }
    .filter-input:focus { border-color: var(--sena-green); background: white; }

    /* Stats Grid */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin: 0 40px 30px;
    }

    .stat-card {
        background: white;
        padding: 24px;
        border-radius: 24px;
        border: 1px solid #eef2f6;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .stat-icon {
        width: 50px; height: 50px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 16px;
    }

    /* Table System */
    .table-container {
        margin: 0 40px 40px;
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
        letter-spacing: 0.5px;
    }

    .premium-table td {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
        vertical-align: middle;
    }

    .comp-code {
        background: #f0fdf4;
        color: var(--sena-green);
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13px;
    }

    .comp-title { font-weight: 700; color: var(--slate-800); }
    .comp-hours { font-weight: 600; color: var(--slate-500); }

    .action-pill {
        width: 38px; height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        transition: all 0.2s;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .action-pill:hover { background: #f8fafc; color: var(--sena-green); border-color: #cbd5e1; }
    .action-pill.delete:hover { background: #fef2f2; color: #ef4444; border-color: #fecaca; }

    /* Alert */
    .premium-alert {
        margin: 0 40px 20px;
        padding: 16px 24px;
        border-radius: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
</style>

<div class="main-content premium-competencia-wrapper">
    <div class="list-hero fade-in">
        <div class="hero-info animate-up" style="animation-delay: 0.1s;">
            <h1>Gestión de Competencias</h1>
            <p>Defina y administre los estándares de conocimiento y habilidades técnicas.</p>
        </div>
        <div class="hero-actions animate-up" style="animation-delay: 0.2s;">
            <a href="<?php echo BASE_PATH; ?>competencia/crear" class="btn-create-competencia">
                <i data-lucide="plus-circle"></i> Nueva Competencia
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-container">
        <div class="stat-card animate-up" style="animation-delay: 0.3s;">
            <div class="stat-icon" style="background: #f0fdf4; color: var(--sena-green);"><i data-lucide="target"></i></div>
            <div>
                <div style="font-size: 24px; font-weight: 900;"><?php echo count($registros); ?></div>
                <div style="font-size: 12px; font-weight: 700; color: #94a3b8;">COMPETENCIAS TOTALES</div>
            </div>
        </div>
        <div class="stat-card animate-up" style="animation-delay: 0.4s;">
            <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><i data-lucide="clock"></i></div>
            <div>
                <div style="font-size: 24px; font-weight: 900;">
                    <?php 
                        $totalH = 0;
                        foreach($registros as $r) $totalH += ($r['comp_horas'] ?? 0);
                        echo $totalH;
                    ?>
                </div>
                <div style="font-size: 12px; font-weight: 700; color: #94a3b8;">HORAS ACUMULADAS</div>
            </div>
        </div>
        <div class="stat-card animate-up" style="animation-delay: 0.5s;">
            <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;"><i data-lucide="book-open"></i></div>
            <div>
                <div style="font-size: 24px; font-weight: 900;"><?php echo count($registros); ?></div>
                <div style="font-size: 12px; font-weight: 700; color: #94a3b8;">ESTÁNDARES ACTIVOS</div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filter-canvas animate-up" style="animation-delay: 0.6s;">
        <div class="filter-group">
            <div class="filter-label">Código / Nombre Corto</div>
            <input type="text" id="v-search-code" class="filter-input" placeholder="Ej: 220501" oninput="v_filterTable()">
        </div>
        <div class="filter-group">
            <div class="filter-label">Unidad de Competencia</div>
            <input type="text" id="v-search-unit" class="filter-input" placeholder="Buscar por descripción..." oninput="v_filterTable()">
        </div>
        <div class="filter-group">
            <div class="filter-label">Horas Mínimas</div>
            <input type="number" id="v-hours-min" class="filter-input" placeholder="0" oninput="v_filterTable()">
        </div>
        <div class="filter-group">
            <div class="filter-label">Horas Máximas</div>
            <input type="number" id="v-hours-max" class="filter-input" placeholder="1000" oninput="v_filterTable()">
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="premium-alert alert-success">
            <i data-lucide="check-circle-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <!-- Tabla -->
    <div class="table-container animate-up" style="animation-delay: 0.7s;">
        <table class="premium-table" id="v-competencia-table">
            <thead>
                <tr>
                    <th>Código / ID</th>
                    <th>Unidad de Competencia</th>
                    <th>Duración Estándar</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 100px; color: #94a3b8;">
                            <i data-lucide="target" style="width: 48px; height: 48px; margin-bottom: 20px;"></i>
                            <div style="font-weight: 800; font-size: 18px;">No hay competencias registradas</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registros as $it): ?>
                        <tr class="competence-row">
                            <td><span class="comp-code"><?php echo htmlspecialchars($it['comp_nombre_corto'] ?? 'N/A'); ?></span></td>
                            <td>
                                <div class="comp-title"><?php echo htmlspecialchars(mb_convert_case($it['comp_nombre_unidad_competencia'], MB_CASE_TITLE, "UTF-8")); ?></div>
                            </td>
                            <td><span class="comp-hours"><?php echo $it['comp_horas'] ?? 0; ?> Horas</span></td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="<?php echo BASE_PATH; ?>competencia/ver/<?php echo $it['comp_id']; ?>" class="action-pill" title="Ver Detalles"><i data-lucide="eye" style="width: 16px;"></i></a>
                                    <a href="<?php echo BASE_PATH; ?>competencia/editar/<?php echo $it['comp_id']; ?>" class="action-pill" title="Editar"><i data-lucide="edit-2" style="width: 16px;"></i></a>
                                    <a href="javascript:void(0)" onclick="v_confirmDelete(<?php echo $it['comp_id']; ?>)" class="action-pill delete" title="Eliminar"><i data-lucide="trash-2" style="width: 16px;"></i></a>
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
    function v_filterTable() {
        const codeQuery = document.getElementById('v-search-code').value.toLowerCase();
        const unitQuery = document.getElementById('v-search-unit').value.toLowerCase();
        const hMin = parseInt(document.getElementById('v-hours-min').value) || 0;
        const hMax = parseInt(document.getElementById('v-hours-max').value) || 99999;

        const rows = document.querySelectorAll('.competence-row');
        rows.forEach(row => {
            const code = row.querySelector('.comp-code').textContent.toLowerCase();
            const unit = row.querySelector('.comp-title').textContent.toLowerCase();
            const hours = parseInt(row.querySelector('.comp-hours').textContent) || 0;

            const matchesCode = code.includes(codeQuery);
            const matchesUnit = unit.includes(unitQuery);
            const matchesHours = hours >= hMin && hours <= hMax;

            row.style.display = (matchesCode && matchesUnit && matchesHours) ? '' : 'none';
        });
    }

    function v_confirmDelete(id) {
        if (confirm('¿Desea eliminar esta competencia permanentemente?')) {
            window.location.href = `<?php echo BASE_PATH; ?>competencia/eliminar/${id}`;
        }
    }

    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
