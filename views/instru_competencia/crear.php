<?php
// Vista: Habilitar Competencia para Instructor (Premium View)
$instructores = $instructores ?? [];
$competenciasPorPrograma = $competenciasPorPrograma ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);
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
        max-width: 800px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .hero-icon {
        width: 80px; height: 80px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 24px;
        display: flex; align-items: center; justify-content: center;
        color: var(--sena-green);
    }

    .hero-text h1 {
        font-size: 32px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    /* Form */
    .form-content-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .field-wrap { display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px; }
    .field-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; }

    .premium-select, .premium-input {
        width: 100%;
        padding: 18px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 20px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        transition: all 0.3s ease;
    }

    .premium-select:focus, .premium-input:focus { border-color: var(--sena-green); background: white; outline: none; }

    .btn-submit-profile {
        background: var(--sena-green);
        color: white;
        padding: 20px 48px;
        border-radius: 20px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center; gap: 12px;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
    }

    .btn-submit-profile:hover { transform: translateY(-2px); background: var(--sena-dark-green); }

    .premium-alert-err {
        background: #fef2f2; color: #991b1b; padding: 20px; border-radius: 24px;
        border: 1px solid #fee2e2; margin-bottom: 30px; font-weight: 700;
    }
</style>

<div class="main-content premium-crear-wrapper">
    <div class="crear-hero">
        <div class="hero-container">
            <div class="hero-icon"><i data-lucide="user-plus" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text">
                <h1>Habilitar Perfil</h1>
                <p>Vincule un instructor con los estándares pedagógicos que está autorizado a dictar.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error']) || isset($_SESSION['errors'])): ?>
            <div class="premium-alert-err">
                <i data-lucide="alert-circle" style="display: inline; vertical-align: middle; margin-right: 8px;"></i>
                <?php echo $_SESSION['error'] ?? 'Corrija los errores para continuar.'; ?>
                <?php unset($_SESSION['error'], $_SESSION['errors']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>instru_competencia/crear" id="v-form-perfil">
            <div class="premium-card">
                
                <div class="field-wrap">
                    <label class="field-label">Seleccionar Instructor</label>
                    <select name="INSTRUCTOR_inst_id" class="premium-select" required>
                        <option value="">Buscar instructor...</option>
                        <?php foreach($instructores as $i): ?>
                            <option value="<?php echo $i['inst_id']; ?>" <?php echo ($old['INSTRUCTOR_inst_id'] ?? '') == $i['inst_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($i['inst_nombres'].' '.$i['inst_apellidos']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field-wrap">
                    <label class="field-label">Estructura Curricular → Competencia</label>
                    <select id="v-combo-mapping" class="premium-select" required onchange="v_splitValues()">
                        <option value="">Seleccione combinación Programa-Competencia...</option>
                        <?php foreach($competenciasPorPrograma as $cp): ?>
                            <?php 
                                $val = ($cp['prog_id'] ?? '') . '|' . ($cp['comp_id'] ?? '');
                                $text = ($cp['prog_denominacion'] ?? 'N/A') . ' ❱ ' . ($cp['comp_nombre_corto'] ?? 'N/A');
                            ?>
                            <option value="<?php echo htmlspecialchars($val); ?>" 
                                <?php if(isset($old['COMPETxPROGRAMA_PROGRAMA_prog_id']) && $old['COMPETxPROGRAMA_PROGRAMA_prog_id'].'|'.$old['COMPETxPROGRAMA_COMPETENCIA_comp_id'] == $val) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($text); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 600; margin-top: 5px;">Solo se muestran mallas curriculares previamente aprobadas.</span>
                    <input type="hidden" name="COMPETxPROGRAMA_PROGRAMA_prog_id" id="v-hidden-prog">
                    <input type="hidden" name="COMPETxPROGRAMA_COMPETENCIA_comp_id" id="v-hidden-comp">
                </div>

                <div class="field-wrap">
                    <label class="field-label">Fecha de Vencimiento de Habilitación</label>
                    <input type="date" name="inscomp_vigencia" class="premium-input" required 
                           value="<?php echo $old['inscomp_vigencia'] ?? date('Y-m-d', strtotime('+1 year')); ?>">
                    <span style="font-size: 11px; color: #94a3b8; font-weight: 600; margin-top: 5px;">Se recomienda una vigencia anual según evaluación de desempeño.</span>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 40px;">
                    <a href="<?php echo BASE_PATH; ?>instru_competencia" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Cancelar</a>
                    <button type="submit" class="btn-submit-profile">
                        <i data-lucide="award"></i> Registrar Habilitación
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function v_splitValues() {
        const combo = document.getElementById('v-combo-mapping');
        const v = combo.value;
        if(v) {
            const p = v.split('|');
            document.getElementById('v-hidden-prog').value = p[0];
            document.getElementById('v-hidden-comp').value = p[1];
        }
    }

    document.getElementById('v-form-perfil').addEventListener('submit', function(e) {
        v_splitValues();
        if(!document.getElementById('v-hidden-prog').value) {
            e.preventDefault();
            alert('Seleccione una combinación válida.');
        }
    });

    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
