<?php
// Vista: Vincular Competencia a Programa (Premium View)
$programas = $programas ?? [];
$competencias = $competencias ?? [];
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

    .premium-vinculo-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .vinculo-hero {
        background: <?php echo (($_SESSION['usuario_rol'] ?? $_SESSION['rol'] ?? '') === 'Coordinador') ? 'var(--sena-green)' : 'linear-gradient(135deg, #0f172a 0%, #1e293b 100%)'; ?>;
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
    .field-label { font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; }

    .premium-select {
        width: 100%;
        padding: 18px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 20px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        transition: all 0.3s ease;
        appearance: none;
        cursor: pointer;
    }

    .premium-select:focus {
        border-color: var(--sena-green);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .connector-box {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 60px;
        margin-bottom: 24px;
        color: #cbd5e1;
    }

    .btn-save-mapping {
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

    .btn-save-mapping:hover { transform: translateY(-2px); background: var(--sena-dark-green); }

    .premium-alert-err {
        background: #fef2f2;
        color: #991b1b;
        padding: 20px;
        border-radius: 24px;
        border: 1px solid #fee2e2;
        margin-bottom: 30px;
        font-weight: 700;
    }
</style>

<div class="main-content premium-vinculo-wrapper">
    <div class="vinculo-hero">
        <div class="hero-container">
            <div class="hero-icon"><i data-lucide="link" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text">
                <h1>Alineación Curricular</h1>
                <p>Establezca los estándares requeridos para los programas de formación.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="premium-alert-err">
                <i data-lucide="alert-circle" style="display: inline; vertical-align: middle; margin-right: 8px;"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>competencia_programa/crear">
            <div class="premium-card">
                
                <div class="field-wrap">
                    <label class="field-label">Programa Destino (Nivel Académico)</label>
                    <select name="programa_id" class="premium-select" required>
                        <option value="">Seleccione el programa...</option>
                        <?php foreach($programas as $p): ?>
                            <option value="<?php echo $p['prog_codigo']; ?>" <?php echo ($old['programa_id'] ?? '') == $p['prog_codigo'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['prog_denominacion']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="connector-box">
                    <i data-lucide="arrow-down" style="width: 30px; height: 30px;"></i>
                </div>

                <div class="field-wrap">
                    <label class="field-label">Estándar de Competencia a Vincular</label>
                    <select name="competencia_id" class="premium-select" required>
                        <option value="">Seleccione la competencia...</option>
                        <?php foreach($competencias as $c): ?>
                            <option value="<?php echo $c['comp_id']; ?>" <?php echo ($old['competencia_id'] ?? '') == $c['comp_id'] ? 'selected' : ''; ?>>
                                [<?php echo $c['comp_nombre_corto']; ?>] <?php echo mb_strimwidth($c['comp_nombre_unidad_competencia'], 0, 80, "..."); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 40px;">
                    <a href="<?php echo BASE_PATH; ?>competencia_programa" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Cancelar</a>
                    <button type="submit" class="btn-save-mapping">
                        <i data-lucide="plus"></i> Confirmar Vinculación
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
