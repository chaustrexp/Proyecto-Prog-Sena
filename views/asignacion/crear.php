<?php
// Vista: Crear Asignación (Premium Administrative View)
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);
$errorMsg   = $_SESSION['error']   ?? '';   unset($_SESSION['error']);
$warningMsg = $_SESSION['warning'] ?? '';   unset($_SESSION['warning']);
$errors     = $_SESSION['errors']  ?? [];   unset($_SESSION['errors']);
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

    .premium-creation-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .creation-hero {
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
        font-size: 36px;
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
    .field-label { font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; letter-spacing: 0.5px; }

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

    /* Feedback Alerts */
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
    .val-warning { background: #fffbeb; color: #92400e; border: 1px solid #fef3c7; }
    .val-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }

    .btn-save-assignment {
        background: var(--sena-green);
        color: white;
        padding: 20px 48px;
        border-radius: 20px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
    }

    .btn-save-assignment:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-save-assignment:not(:disabled):hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
    }

    .spinner-sena {
        width: 16px; height: 16px; border: 2px solid #39A900; border-top-color: transparent;
        border-radius: 50%; animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="main-content premium-creation-wrapper">
    <div class="creation-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon animate-up" style="animation-delay: 0.1s;"><i data-lucide="calendar-plus" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Nueva Asignación</h1>
                <p>Planifique la programación académica vinculando recursos y competencias.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if ($errorMsg || !empty($errors)): ?>
            <div class="val-feedback val-danger animate-up" style="margin-bottom: 30px; padding: 20px;">
                <i data-lucide="alert-octagon"></i>
                <div style="font-weight: 800;">
                    <?php echo htmlspecialchars($errorMsg); ?>
                    <?php foreach($errors as $e): ?> <div>• <?php echo htmlspecialchars($e); ?></div> <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" id="asigForm" action="<?php echo BASE_PATH; ?>asignacion/crear">
            <input type="hidden" name="instructor_inst_id" id="hidden_inst_id">

            <!-- Card 1: Contexto Académico -->
            <div class="premium-card animate-up" style="animation-delay: 0.3s;">
                <div class="card-heading"><i data-lucide="book-open"></i> Contexto Académico</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Ficha de Formación</label>
                        <select name="ficha_id" id="ficha_id" class="premium-select" required onchange="v_onFichaChange(this.value)">
                            <option value="">Seleccione una ficha...</option>
                            <?php foreach ($fichas as $f): ?>
                                <option value="<?php echo $f['fich_id']; ?>" data-programa="<?php echo htmlspecialchars($f['prog_denominacion'] ?? ''); ?>">
                                    Ficha <?php echo str_pad($f['fich_id'], 7, '0', STR_PAD_LEFT); ?> — <?php echo htmlspecialchars($f['prog_denominacion'] ?? ''); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="v-ficha-extra" style="font-size: 12px; font-weight: 700; color: var(--sena-green); margin-top: 5px; display: none;">
                            <i data-lucide="check-circle" style="width: 12px; display: inline; vertical-align: middle;"></i> PROGRAMA: <span id="v-prog-name"></span>
                        </div>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Competencia a Desarrollar</label>
                        <select name="competencia_id" id="competencia_id" class="premium-select" required>
                            <option value="">Seleccione primero la ficha...</option>
                        </select>
                        <div id="v-comp-feedback"></div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Cronograma -->
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="card-heading"><i data-lucide="clock"></i> Franja de Ejecución</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Rango de Fechas</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="premium-input" required onchange="v_triggerAvailability()">
                            <input type="date" name="fecha_fin" id="fecha_fin" class="premium-input" required onchange="v_triggerAvailability()">
                        </div>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Horario (Inicio - Fin)</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <input type="time" name="hora_inicio" id="hora_inicio" class="premium-input" value="07:00" onchange="v_triggerAvailability()">
                            <input type="time" name="hora_fin" id="hora_fin" class="premium-input" value="22:00" onchange="v_triggerAvailability()">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Recursos -->
            <div class="premium-card animate-up" style="animation-delay: 0.5s;">
                <div class="card-heading"><i data-lucide="users"></i> Recursos Asignados</div>
                <div class="form-row">
                    <div class="field-wrap">
                        <label class="field-label">Instructor a Cargo</label>
                        <select name="instructor_id" id="instructor_id" class="premium-select" required onchange="v_onInstructorChange(this)">
                            <option value="">Seleccione instructor...</option>
                            <?php foreach ($instructores as $i): ?>
                                <option value="<?php echo $i['inst_id']; ?>" data-estado="<?php echo $i['inst_estado'] ?? 'Activo'; ?>">
                                    <?php echo htmlspecialchars($i['inst_nombres'] . ' ' . $i['inst_apellidos']); ?> (<?php echo $i['inst_estado'] ?? 'Activo'; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="v-inst-feedback"></div>
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Ambiente de Formación</label>
                        <select name="ambiente_id" id="ambiente_id" class="premium-select" onchange="v_onAmbienteChange(this.value)">
                            <option value="">Sin ambiente específico...</option>
                            <?php foreach ($ambientes as $a): ?>
                                <option value="<?php echo $a['amb_id']; ?>">
                                    <?php echo htmlspecialchars($a['amb_nombre']); ?> <?php if(!empty($a['sede_nombre'])) echo "(".htmlspecialchars($a['sede_nombre']).")"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="v-amb-feedback"></div>
                    </div>
                </div>
            </div>

            <div class="animate-up" style="display: flex; justify-content: flex-end; gap: 16px; margin-bottom: 100px; animation-delay: 0.6s;">
                <a href="<?php echo BASE_PATH; ?>asignacion" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Cancelar</a>
                <button type="submit" id="v-submit-btn" class="btn-save-assignment">
                    <i data-lucide="save"></i> Confirmar Programación
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const API_BASE = '<?php echo BASE_PATH; ?>';
    let instTimer, ambTimer;

    function v_onFichaChange(fid) {
        const sel = document.getElementById('ficha_id');
        const opt = sel.options[sel.selectedIndex];
        const prog = opt?.dataset?.programa;
        
        if (prog) {
            document.getElementById('v-prog-name').textContent = prog;
            document.getElementById('v-ficha-extra').style.display = 'block';
        } else {
            document.getElementById('v-ficha-extra').style.display = 'none';
        }

        const cSel = document.getElementById('competencia_id');
        const cFed = document.getElementById('v-comp-feedback');
        
        if (!fid) {
            cSel.innerHTML = '<option value="">Seleccione primero la ficha...</option>';
            cFed.innerHTML = '';
            return;
        }

        cFed.innerHTML = `<div class="val-feedback val-warning"><div class="spinner-sena"></div> Cargando competencias CU-02...</div>`;
        
        fetch(`${API_BASE}asignacion/getCompetenciasPendientes?ficha_id=${fid}`)
            .then(r => r.json())
            .then(data => {
                if(!data.ok) throw new Error();
                cSel.innerHTML = '<option value="">Seleccione competencia...</option>';
                data.competencias.forEach(c => {
                    const o = document.createElement('option');
                    o.value = c.comp_id;
                    o.text = (c.ya_asignada == 1 ? '🔒 ' : '✅ ') + c.comp_nombre_corto;
                    if(c.ya_asignada == 1) o.style.color = '#94a3b8';
                    cSel.appendChild(o);
                });
                const p = data.competencias.filter(c => c.ya_asignada == 0).length;
                cFed.innerHTML = `<div class="val-feedback val-success"><i data-lucide="check"></i> CU-02: Encontradas ${p} competencias pendientes.</div>`;
                if(typeof lucide !== 'undefined') lucide.createIcons();
            })
            .catch(() => cFed.innerHTML = `<div class="val-feedback val-danger">Error al cargar datos académicos.</div>`);
    }

    function v_onInstructorChange(sel) {
        const id = sel.value;
        const est = sel.options[sel.selectedIndex]?.dataset?.estado;
        const fed = document.getElementById('v-inst-feedback');
        document.getElementById('hidden_inst_id').value = id;

        if (!id) { fed.innerHTML = ''; return; }
        if (est !== 'Activo') {
            fed.innerHTML = `<div class="val-feedback val-danger"><i data-lucide="x-circle"></i> CU-01: Instructor INACTIVO.</div>`;
            if(typeof lucide !== 'undefined') lucide.createIcons();
            return;
        }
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
            const p = `fecha_inicio=${document.getElementById('fecha_inicio').value}&fecha_fin=${document.getElementById('fecha_fin').value}&hora_inicio=${document.getElementById('hora_inicio').value}&hora_fin=${document.getElementById('hora_fin').value}`;
            fed.innerHTML = `<div class="val-feedback val-warning"><div class="spinner-sena"></div> Validando CU-01...</div>`;
            fetch(`${API_BASE}asignacion/validarInstructor?instructor_id=${id}&${p}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.activo) fed.innerHTML = `<div class="val-feedback val-danger">CU-01: INACTIVO</div>`;
                    else if (data.cruces.length) fed.innerHTML = `<div class="val-feedback val-danger"><i data-lucide="alert-triangle"></i> CU-01: Cruce con Ficha ${data.cruces[0].ficha_numero}</div>`;
                    else fed.innerHTML = `<div class="val-feedback val-success"><i data-lucide="check"></i> CU-01: Disponible</div>`;
                    if(typeof lucide !== 'undefined') lucide.createIcons();
                });
        }, 600);
    }

    function v_onAmbienteChange(aid) {
        const fed = document.getElementById('v-amb-feedback');
        if (!aid) { fed.innerHTML = ''; return; }

        clearTimeout(ambTimer);
        ambTimer = setTimeout(() => {
            const p = `fecha_inicio=${document.getElementById('fecha_inicio').value}&fecha_fin=${document.getElementById('fecha_fin').value}&hora_inicio=${document.getElementById('hora_inicio').value}&hora_fin=${document.getElementById('hora_fin').value}`;
            fed.innerHTML = `<div class="val-feedback val-warning"><div class="spinner-sena"></div> Validando CU-03...</div>`;
            fetch(`${API_BASE}asignacion/checkAmbiente?ambiente_id=${aid}&${p}`)
                .then(r => r.json())
                .then(data => {
                    if (data.disponible) fed.innerHTML = `<div class="val-feedback val-success"><i data-lucide="check"></i> CU-03: Ambiente libre.</div>`;
                    else fed.innerHTML = `<div class="val-feedback val-danger"><i data-lucide="x"></i> CU-03: Reservado por ${data.conflictos[0]?.instructor_nombre || 'otro'}.</div>`;
                    if(typeof lucide !== 'undefined') lucide.createIcons();
                });
        }, 600);
    }

    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
