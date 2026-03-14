<?php
// Vista: Crear Competencia (Premium View)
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

    .premium-crear-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .crear-hero {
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
        font-size: 32px;
        font-weight: 950;
        margin: 0;
        letter-spacing: -1.5px;
        color: white !important;
    }

    /* Form Layout */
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
    .field-label { font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; letter-spacing: 0.5px; }

    .premium-input, .premium-textarea {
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

    .premium-input:focus, .premium-textarea:focus {
        border-color: var(--sena-green);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .helper-text { font-size: 12px; color: #94a3b8; font-weight: 600; }

    .btn-save-competencia {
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
        transition: all 0.3s;
    }

    .btn-save-competencia:hover { transform: translateY(-2px); background: var(--sena-dark-green); }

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

<div class="main-content premium-crear-wrapper">
    <div class="crear-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon animate-up" style="animation-delay: 0.1s;"><i data-lucide="target" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Nuevo Estándar</h1>
                <p>Registre una nueva competencia técnica para el catálogo institucional.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error']) || isset($_SESSION['errors'])): ?>
            <div class="premium-alert-err animate-up" style="animation-delay: 0.3s;">
                <i data-lucide="alert-circle" style="display: inline; vertical-align: middle; margin-right: 8px;"></i>
                <?php echo $_SESSION['error'] ?? 'Se detectaron errores en el formulario.'; ?>
                <?php unset($_SESSION['error'], $_SESSION['errors']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>competencia/crear">
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="field-wrap">
                    <label class="field-label">Código de la Competencia</label>
                    <input type="text" name="nombre_corto" class="premium-input" placeholder="Ej: 220501001" 
                           required value="<?php echo htmlspecialchars($old['nombre_corto'] ?? ''); ?>">
                    <span class="helper-text">Identificador institucional único según diseño curricular.</span>
                </div>

                <div class="field-wrap">
                    <label class="field-label">Carga Horaria (Certificable)</label>
                    <input type="number" name="horas" class="premium-input" placeholder="Horas totales" 
                           required min="1" value="<?php echo htmlspecialchars($old['horas'] ?? ''); ?>">
                    <span class="helper-text">Duración total estimada para el desarrollo de la competencia.</span>
                </div>

                <div class="field-wrap">
                    <label class="field-label">Nombre / Unidad de Competencia</label>
                    <textarea name="nombre_unidad_competencia" class="premium-textarea" rows="5" 
                              placeholder="Describa la acción que el aprendiz debe realizar..." required><?php echo htmlspecialchars($old['nombre_unidad_competencia'] ?? ''); ?></textarea>
                    <span class="helper-text">Definición clara y técnica de la competencia a desarrollar.</span>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 20px;">
                    <a href="<?php echo BASE_PATH; ?>competencia" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Cancelar</a>
                    <button type="submit" class="btn-save-competencia">
                        <i data-lucide="save"></i> Registrar Estándar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
