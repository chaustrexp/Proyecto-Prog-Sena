<?php
// Vista de editar coordinacion (Vista Administrativa Premium)
$it = $data['registro'] ?? null;
$centros = $data['centros'] ?? [];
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
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 32px;
        position: relative;
        z-index: 2;
    }

    .hero-icon-box {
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
        color: #ffffff !important;
    }

    /* Form Layout */
    .form-content-container {
        max-width: 1000px;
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

    .premium-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 800;
        color: var(--slate-800);
        margin-bottom: 24px;
    }

    .premium-card-title i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 8px;
        border-radius: 12px;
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
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-premium {
        width: 100%;
        padding: 16px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        font-size: 15px;
        font-weight: 600;
        color: var(--slate-800);
        transition: all 0.3s ease;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--sena-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.05);
    }

    .btn-save {
        background: var(--sena-green);
        color: white;
        padding: 20px 40px;
        border-radius: 20px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .btn-save:hover {
        background: var(--sena-dark-green);
        transform: translateY(-2px);
    }
</style>

<div class="main-content premium-edit-wrapper">
    <div class="edit-hero">
        <div class="hero-container">
            <div class="hero-icon-box">
                <i data-lucide="edit-3" style="width: 36px; height: 36px;"></i>
            </div>
            <div class="hero-text">
                <h1>Editar Coordinación</h1>
                <p>Gestione los parámetros y accesos para <strong><?php echo htmlspecialchars($it['coord_nombre']); ?></strong>.</p>
            </div>
        </div>
    </div>

    <div class="form-content-container">
        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca;">
                <i data-lucide="alert-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_PATH; ?>coordinacion/update/<?php echo $it['coord_id']; ?>">
            <div style="display: flex; flex-direction: column; gap: 32px;">
                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="info"></i>
                        Información Despacho
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group" style="grid-column: span 2;">
                            <label class="field-label">Nombre de la Coordinación</label>
                            <input type="text" name="coord_nombre" required class="input-premium" 
                                   value="<?php echo htmlspecialchars($it['coord_nombre']); ?>">
                        </div>
                        <div class="field-group" style="grid-column: span 2;">
                            <label class="field-label">Centro de Formación</label>
                            <select name="centro_formacion_cent_id" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <?php foreach ($centros as $c): ?>
                                    <option value="<?php echo $c['cent_id']; ?>" <?php echo ($it['centro_formacion_cent_id'] == $c['cent_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($c['cent_nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="shield"></i>
                        Accesos y Estado
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group">
                            <label class="field-label">Correo Institucional</label>
                            <input type="email" name="correo" required class="input-premium" 
                                   value="<?php echo htmlspecialchars($it['correo'] ?? ''); ?>">
                        </div>
                        <div class="field-group">
                            <label class="field-label">Nueva Contraseña (Opcional)</label>
                            <input type="password" name="password" class="input-premium" 
                                   placeholder="Dejar vacio para no cambiar">
                        </div>
                        <div class="field-group" style="grid-column: span 2;">
                            <label class="field-label">Estado de la Dependencia</label>
                            <select name="estado" required class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                <option value="Activo" <?php echo (($it['estado'] ?? 'Activo') == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                                <option value="Inactivo" <?php echo (($it['estado'] ?? 'Activo') == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 10px; padding-bottom: 40px;">
                    <a href="<?php echo BASE_PATH; ?>coordinacion" style="text-decoration: none; color: var(--slate-500); font-weight: 700; padding: 20px 32px; border-radius: 20px; background: #f1f5f9;">
                        Descartar
                    </a>
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Actualizar Coordinación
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
