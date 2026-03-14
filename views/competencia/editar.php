<?php
// Vista: Editar Competencia (Premium View)
$it = $registro ?? null;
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

    .premium-editar-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero */
    .editar-hero {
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
    .field-label { font-size: 11px; font-weight: 800; color: var(--slate-500); text-transform: uppercase; }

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

    .premium-input:focus, .premium-textarea:focus { border-color: var(--sena-green); background: white; outline: none; }

    .btn-update-competencia {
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

    .btn-update-competencia:hover { transform: translateY(-2px); background: #000; }
</style>

<div class="main-content premium-editar-wrapper">
    <div class="editar-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon animate-up" style="animation-delay: 0.1s;"><i data-lucide="edit-3" style="width: 40px; height: 40px;"></i></div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Actualizar Estándar</h1>
                <p>Modificando la competencia institucional ID: <?php echo $it['comp_id']; ?>.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <form method="POST" action="<?php echo BASE_PATH; ?>competencia/editar/<?php echo $it['comp_id']; ?>">
            <div class="premium-card animate-up" style="animation-delay: 0.3s;">
                <div class="field-wrap">
                    <label class="field-label">Código de la Competencia</label>
                    <input type="text" name="nombre_corto" class="premium-input" 
                           value="<?php echo htmlspecialchars($it['comp_nombre_corto']); ?>" required>
                </div>

                <div class="field-wrap">
                    <label class="field-label">Horas Certificables</label>
                    <input type="number" name="horas" class="premium-input" 
                           value="<?php echo htmlspecialchars($it['comp_horas']); ?>" required min="1">
                </div>

                <div class="field-wrap">
                    <label class="field-label">Unidad de Competencia</label>
                    <textarea name="nombre_unidad_competencia" class="premium-textarea" rows="6" 
                              required><?php echo htmlspecialchars($it['comp_nombre_unidad_competencia']); ?></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 20px;">
                    <a href="<?php echo BASE_PATH; ?>competencia" style="text-decoration: none; padding: 20px 40px; border-radius: 20px; background: #f1f5f9; color: var(--slate-500); font-weight: 800;">Cancelar</a>
                    <button type="submit" class="btn-update-competencia">
                        <i data-lucide="save"></i> Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if(typeof lucide !== 'undefined') lucide.createIcons();
</script>
