<?php
// Vista: Editar Asignación (Premium Administrative View)
$it = $registro ?? null;
$fichas = $fichas ?? [];
$instructores = $instructores ?? [];
$ambientes = $ambientes ?? [];
$competencias = $competencias ?? [];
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
    /* Container */
    .premium-form-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .form-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 40px;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .hero-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sena-green);
    }

    .hero-text h1 {
        font-size: 34px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    /* Form Layout */
    .form-content-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
        margin-bottom: 32px;
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 850;
        color: var(--slate-800);
        margin-bottom: 30px;
    }

    .card-heading i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 8px;
        border-radius: 12px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin-bottom: 24px;
    }

    .field-wrap { display: flex; flex-direction: column; gap: 10px; }
    .field-label { font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; }

    .premium-input, .premium-select {
        width: 100%;
        padding: 16px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 18px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        transition: all 0.3s ease;
    }

    .premium-input:focus, .premium-select:focus {
        border-color: var(--sena-green);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .val-feedback {
        margin-top: 10px;
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .val-success { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
    .val-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }

    .btn-update-assignment {
        background: var(--slate-900);
        color: white;
        padding: 20px 48px;
        border-radius: 20px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
    }

    .btn-update-assignment:hover { transform: translateY(-2px); background: #000; }
</style>

<div class="main-content premium-edit-wrapper">
    <div class="edit-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon animate-up" style="animation-delay: 0.1s;"><i data-lucide="edit-3" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Modificar Asignación</h1>
                <p>Ajuste los parámetros de la programación para la Ficha #<?php echo htmlspecialchars($it['ficha_numero'] ?? ''); ?>.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <form method="POST" action="<?php echo BASE_PATH; ?>asignacion/update/<?php echo $it['asig_id']; ?>">
            
            <!-- Contexto -->
            <div class="premium-card animate-up" style="animation-delay: 0.3s;">
                <div class="card-heading"><i data-lucide="book-open"></i> Parámetros de la Cohorte</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Ficha de Formación</label>
                        <select name="ficha_id" id="ficha_id" class="premium-select" required onchange="v_onFichaChange(this.value)">
                            <?php foreach ($fichas as $f): ?>
                                <option value="<?php echo $f['fich_id']; ?>" 
                                    <?php echo ($f['fich_id'] == $it['FICHA_fich_id']) ? 'selected' : ''; ?>
                                    data-programa="<?php echo htmlspecialchars($f['prog_denominacion'] ?? ''); ?>">
                                    Ficha <?php echo str_pad($f['fich_id'], 7, '0', STR_PAD_LEFT); ?> — <?php echo htmlspecialchars($f['prog_denominacion'] ?? ''); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Competencia</label>
                        <select name="competencia_id" id="competencia_id" class="premium-select" required>
                            <?php foreach ($competencias as $c): ?>
                                <option value="<?php echo $c['comp_id']; ?>" <?php echo ($c['comp_id'] == $it['COMPETENCIA_comp_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['comp_nombre_corto']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Horario -->
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="card-heading"><i data-lucide="calendar"></i> Ajuste de Temporalidad</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Vigencia (Inicio - Fin)</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="premium-input" 
                                   value="<?php echo $it['asig_fecha_ini']; ?>" onchange="v_triggerAvailability()">
                            <input type="date" name="fecha_fin" id="fecha_fin" class="premium-input" 
                                   value="<?php echo $it['asig_fecha_fin']; ?>" onchange="v_triggerAvailability()">
                        </div>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Intensidad Horaria</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <input type="time" name="hora_inicio" id="hora_inicio" class="premium-input" value="07:00" onchange="v_triggerAvailability()">
                            <input type="time" name="hora_fin" id="hora_fin" class="premium-input" value="22:00" onchange="v_triggerAvailability()">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recursos -->
            <div class="premium-card animate-up" style="animation-delay: 0.5s;">
                <div class="card-heading"><i data-lucide="users"></i> Recursos Operativos</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Instructor Responsable</label>
                        <select name="instructor_id" id="instructor_id" class="premium-select" required onchange="v_onInstructorChange(this)">
                            <?php foreach ($instructores as $i): ?>
                                <option value="<?php echo $i['inst_id']; ?>" 
                                    <?php echo ($i['inst_id'] == $it['INSTRUCTOR_inst_id']) ? 'selected' : ''; ?>
                                    data-estado="<?php echo $i['inst_estado'] ?? 'Activo'; ?>">
                                    <?php echo htmlspecialchars($i['inst_nombres'] . ' ' . $i['inst_apellidos']); ?> (<?php echo $i['inst_estado'] ?? 'Activo'; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="v-inst-feedback"></div>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Ubicación / Ambiente</label>
                        <select name="ambiente_id" id="ambiente_id" class="premium-select" onchange="v_onAmbienteChange(this.value)">
                            <option value="">Sin ambiente...</option>
                            <?php foreach ($ambientes as $a): ?>
                                <option value="<?php echo $a['amb_id']; ?>" <?php echo ($a['amb_id'] == $it['AMBIENTE_amb_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($a['amb_nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="v-amb-feedback"></div>
                    </div>
                </div>
            </div>

            <div class="animate-up" style="display: flex; justify-content: flex-end; gap: 16px; margin-bottom: 100px; animation-delay: 0.6s;">
                <a href="<?php echo BASE_PATH; ?>asignacion" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Descartar</a>
                <button type="submit" class="btn-update-assignment">
                    <i data-lucide="save"></i> Aplicar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const API_BASE = '<?php echo BASE_PATH; ?>';
    const ASIG_ID = '<?php echo $it['asig_id']; ?>';
    let instTimer, ambTimer;

    function v_onInstructorChange(sel) {
        v_checkInstructorAvailability();
    }

    function v_triggerAvailability() {
        v_checkInstructorAvailability();
        v_onAmbienteChange(document.getElementById('ambiente_id').value);
    }

    function v_checkInstructorAvailability() {
        const id = document.getElementById('instructor_id').value;
        const fed = document.getElementById('v-inst-feedback');
        if (!id) return;

        clearTimeout(instTimer);
        instTimer = setTimeout(() => {
            const p = `fecha_inicio=${document.getElementById('fecha_inicio').value}&fecha_fin=${document.getElementById('fecha_fin').value}&hora_inicio=${document.getElementById('hora_inicio').value}&hora_fin=${document.getElementById('hora_fin').value}&excluir_id=${ASIG_ID}`;
            fed.innerHTML = `<div class="val-feedback val-warning">Validando CU-01...</div>`;
            fetch(`${API_BASE}asignacion/validarInstructor?instructor_id=${id}&${p}`)
                .then(r => r.json())
                .then(data => {
                    if (data.cruces.length) fed.innerHTML = `<div class="val-feedback val-danger"><i data-lucide="alert-triangle"></i> CU-01: Cruce con Ficha ${data.cruces[0].ficha_numero}</div>`;
                    else fed.innerHTML = `<div class="val-feedback val-success"><i data-lucide="check"></i> CU-01: Instructor Disponible</div>`;
                    if(typeof lucide !== 'undefined') lucide.createIcons();
                });
        }, 600);
    }

    function v_onAmbienteChange(aid) {
        const fed = document.getElementById('v-amb-feedback');
        if (!aid) { fed.innerHTML = ''; return; }

        clearTimeout(ambTimer);
        ambTimer = setTimeout(() => {
            const p = `fecha_inicio=${document.getElementById('fecha_inicio').value}&fecha_fin=${document.getElementById('fecha_fin').value}&hora_inicio=${document.getElementById('hora_inicio').value}&hora_fin=${document.getElementById('hora_fin').value}&excluir_id=${ASIG_ID}`;
            fed.innerHTML = `<div class="val-feedback val-warning">Validando CU-03...</div>`;
            fetch(`${API_BASE}asignacion/checkAmbiente?ambiente_id=${aid}&${p}`)
                .then(r => r.json())
                .then(data => {
                    if (data.disponible) fed.innerHTML = `<div class="val-feedback val-success"><i data-lucide="check"></i> CU-03: Ambiente disponible.</div>`;
                    else fed.innerHTML = `<div class="val-feedback val-danger"><i data-lucide="x"></i> CU-03: Reservado por ${data.conflictos[0]?.instructor_nombre || 'otro'}.</div>`;
                    if(typeof lucide !== 'undefined') lucide.createIcons();
                });
        }, 600);
    }

    document.addEventListener('DOMContentLoaded', v_triggerAvailability);
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
