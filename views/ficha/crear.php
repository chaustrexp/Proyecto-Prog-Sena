<?php
// Vista de crear ficha (Vista Administrativa Premium)
$programas = $programas ?? [];
$instructores = $instructores ?? [];
$coordinaciones = $coordinaciones ?? [];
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
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        max-width: 1200px;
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

    .premium-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 32px;
    }

    .premium-card-title i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 10px;
        border-radius: 14px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .field-label {
        font-size: 11px;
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
        padding: 20px 48px;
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

    .date-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
</style>

<div class="main-content premium-create-wrapper">
    <div class="create-hero fade-in">
        <div class="hero-container">
            <div class="hero-icon-box animate-up" style="animation-delay: 0.1s;">
                <i data-lucide="hash" style="width: 48px; height: 48px;"></i>
            </div>
            <div class="hero-text animate-up" style="animation-delay: 0.2s;">
                <h1>Nueva Ficha</h1>
                <p>Configure los parámetros de una nueva cohorte de formación.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="animate-up" style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca; margin-bottom: 32px; animation-delay: 0.3s;">
                <i data-lucide="alert-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>ficha/store">
            <div class="premium-card animate-up" style="animation-delay: 0.4s;">
                <div class="premium-card-title">
                    <i data-lucide="book-open"></i>
                    Identificación Académica
                </div>
                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label">Número de Ficha</label>
                        <div class="input-wrapper">
                            <i data-lucide="hash"></i>
                            <input type="number" name="fich_numero" required class="input-premium" 
                                   placeholder="Ej: 2673231" value="<?php echo htmlspecialchars($old['fich_numero'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Programa de Formación</label>
                        <div class="input-wrapper">
                            <i data-lucide="graduation-cap"></i>
                            <select name="PROGRAMA_prog_id" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Seleccione programa...</option>
                                <?php foreach ($programas as $p): ?>
                                    <option value="<?php echo $p['prog_codigo']; ?>" <?php echo (isset($old['PROGRAMA_prog_id']) && $old['PROGRAMA_prog_id'] == $p['prog_codigo']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($p['prog_denominacion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="premium-card">
                <div class="premium-card-title">
                    <i data-lucide="clock"></i>
                    Cronograma y Jornada
                </div>
                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label">Jornada de Formación</label>
                        <div class="input-wrapper">
                            <i data-lucide="sun"></i>
                            <select name="fich_jornada" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Seleccione jornada...</option>
                                <option value="Mañana" <?php echo (isset($old['fich_jornada']) && $old['fich_jornada'] == 'Mañana') ? 'selected' : ''; ?>>Mañana</option>
                                <option value="Tarde" <?php echo (isset($old['fich_jornada']) && $old['fich_jornada'] == 'Tarde') ? 'selected' : ''; ?>>Tarde</option>
                                <option value="Noche" <?php echo (isset($old['fich_jornada']) && $old['fich_jornada'] == 'Noche') ? 'selected' : ''; ?>>Noche</option>
                                <option value="Mixta" <?php echo (isset($old['fich_jornada']) && $old['fich_jornada'] == 'Mixta') ? 'selected' : ''; ?>>Mixta</option>
                            </select>
                        </div>
                    </div>
                    <div class="field-group">
                        <div class="date-row">
                            <div class="field-group">
                                <label class="field-label">Inicio Lectiva</label>
                                <input type="date" name="fich_fecha_ini_lectiva" required class="input-premium" style="padding-left: 16px;" value="<?php echo htmlspecialchars($old['fich_fecha_ini_lectiva'] ?? ''); ?>">
                            </div>
                            <div class="field-group">
                                <label class="field-label">Fin Lectiva</label>
                                <input type="date" name="fich_fecha_fin_lectiva" required class="input-premium" style="padding-left: 16px;" value="<?php echo htmlspecialchars($old['fich_fecha_fin_lectiva'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="premium-card">
                <div class="premium-card-title">
                    <i data-lucide="user-plus"></i>
                    Liderazgo y Supervisión
                </div>
                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label">Instructor Líder</label>
                        <div class="input-wrapper">
                            <i data-lucide="user-check"></i>
                            <select name="INSTRUCTOR_inst_id_lider" class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Sin asignar...</option>
                                <?php foreach ($instructores as $ins): ?>
                                    <option value="<?php echo $ins['inst_id']; ?>" <?php echo (isset($old['INSTRUCTOR_inst_id_lider']) && $old['INSTRUCTOR_inst_id_lider'] == $ins['inst_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ins['inst_nombres'] . ' ' . $ins['inst_apellidos']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Coordinación Responsable</label>
                        <div class="input-wrapper">
                            <i data-lucide="shield"></i>
                            <select name="COORDINACION_coord_id" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="">Seleccione coordinación...</option>
                                <?php foreach ($coordinaciones as $c): ?>
                                    <option value="<?php echo $c['coord_id']; ?>" <?php echo (isset($old['COORDINACION_coord_id']) && $old['COORDINACION_coord_id'] == $c['coord_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($c['coord_nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 16px; margin-bottom: 60px;">
                <a href="<?php echo BASE_PATH; ?>ficha" style="text-decoration: none; color: var(--slate-500); font-weight: 700; padding: 20px 40px; border-radius: 20px; background: #f1f5f9;">
                    Cancelar
                </a>
                <button type="submit" class="btn-save">
                    <i data-lucide="save"></i>
                    Crear Ficha de Formación
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
