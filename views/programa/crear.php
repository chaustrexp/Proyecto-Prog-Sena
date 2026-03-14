<?php
// Vista de crear programa (Vista Administrativa Premium)
$titulos = $titulos ?? [];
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
        --slate-600: #475569;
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
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 40px;
        position: relative;
        z-index: 2;
    }

    .hero-icon-box {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sena-green);
    }

    .hero-text h1 {
        font-size: 38px;
        font-weight: 900;
        margin: 0;
        letter-spacing: -1.5px;
        color: #ffffff !important;
    }

    .hero-text p {
        font-size: 16px;
        opacity: 0.8;
        margin-top: 8px;
        color: rgba(255, 255, 255, 0.8) !important;
    }

    /* Form Layout */
    .form-content-container {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 0 20px;
    }

    .premium-card {
        background: white;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eef2f6;
    }

    .premium-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 30px;
    }

    .premium-card-title i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 10px;
        border-radius: 14px;
    }

    .form-grid-premium {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .field-label {
        font-size: 12px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        color: var(--slate-400);
    }

    .input-premium {
        width: 100%;
        padding: 16px 16px 16px 48px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 18px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        transition: all 0.3s ease;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--sena-green);
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
        outline: none;
    }

    .btn-save {
        background: var(--sena-green);
        color: white;
        padding: 20px 40px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 16px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
    }

    .btn-save:hover {
        background: var(--sena-dark-green);
        transform: translateY(-3px);
    }
</style>

<div class="main-content premium-create-wrapper">
    <!-- Breadcrumbs -->
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700;">
        <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <a href="<?php echo BASE_PATH; ?>programa" style="color: var(--slate-400); text-decoration: none;">Programas</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <span style="color: var(--sena-green);">Nuevo Programa</span>
    </div>

    <div class="create-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon-box animate-up" style="animation-delay: 0.1s;">
                <i data-lucide="graduation-cap" style="width: 48px; height: 48px;"></i>
            </div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Registrar Programa</h1>
                <p>Cree una nueva oferta académica para el centro de formación.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="animate-up" style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca; margin-bottom: 24px; animation-delay: 0.3s;">
                <i data-lucide="alert-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>programa/create">
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="premium-card-title">
                    <i data-lucide="book-open"></i>
                    Definición del Programa
                </div>
                
                <div class="form-grid-premium">
                    <div class="field-group" style="grid-column: span 2;">
                        <label class="field-label">Denominación del Programa</label>
                        <div class="input-wrapper">
                            <i data-lucide="pencil"></i>
                            <input type="text" name="prog_denominacion" required class="input-premium" 
                                   placeholder="Ej: Análisis y Desarrollo de Software" 
                                   value="<?php echo htmlspecialchars($old['prog_denominacion'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Título que Otorga</label>
                        <div class="input-wrapper">
                            <i data-lucide="award"></i>
                            <select name="titulo_programa_titpro_id" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Seleccione un título...</option>
                                <?php foreach ($titulos as $t): ?>
                                    <option value="<?php echo $t['titpro_id']; ?>" <?php echo (isset($old['titulo_programa_titpro_id']) && $old['titulo_programa_titpro_id'] == $t['titpro_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($t['titpro_nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Tipo / Nivel</label>
                        <div class="input-wrapper">
                            <i data-lucide="layers"></i>
                            <select name="prog_tipo" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Seleccione un nivel...</option>
                                <option value="Tecnólogo" <?php echo (isset($old['prog_tipo']) && $old['prog_tipo'] == 'Tecnólogo') ? 'selected' : ''; ?>>Tecnólogo</option>
                                <option value="Técnico" <?php echo (isset($old['prog_tipo']) && $old['prog_tipo'] == 'Técnico') ? 'selected' : ''; ?>>Técnico</option>
                                <option value="Especialización" <?php echo (isset($old['prog_tipo']) && $old['prog_tipo'] == 'Especialización') ? 'selected' : ''; ?>>Especialización</option>
                                <option value="Curso Corto" <?php echo (isset($old['prog_tipo']) && $old['prog_tipo'] == 'Curso Corto') ? 'selected' : ''; ?>>Curso Corto</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="animate-up" style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 40px; padding-top: 32px; border-top: 1px solid #f1f5f9; animation-delay: 0.5s;">
                    <a href="<?php echo BASE_PATH; ?>programa" style="text-decoration: none; color: var(--slate-500); font-weight: 700; padding: 18px 32px; border-radius: 20px; background: #f1f5f9; display: inline-flex; align-items: center; gap: 8px;">
                        Cancelar
                    </a>
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Guardar Programa
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
