<?php
// Vista de editar centro_formacion (Vista Administrativa Premium)
// Los datos vienen del controlador: $data['registro']
$it = $data['registro'] ?? null;
?>

<style>
    :root {
        --sena-green: #39A900;
        --sena-dark-green: #064e3b;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-600: #475569;
        --slate-500: #64748b;
        --white: #ffffff;
    }

    .premium-edit-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    /* Hero Section para Edición */
    .edit-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .edit-hero::after {
        content: '';
        position: absolute;
        top: -10%;
        right: -5%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(57, 169, 0, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-container {
        max-width: 1200px;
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
        font-weight: 900;
        margin: 0;
        letter-spacing: -1px;
        color: #ffffff !important;
    }

    .hero-text p {
        font-size: 14px;
        opacity: 0.8;
        margin-top: 4px;
        color: rgba(255, 255, 255, 0.8) !important;
    }

    /* Layout Formulario */
    .form-layout-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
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
        margin-bottom: 30px;
    }

    .premium-card-title i {
        color: var(--sena-green);
        background: #f0fdf4;
        padding: 8px;
        border-radius: 12px;
    }

    /* Campos de Entrada */
    .form-grid-premium {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .field-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-left: 4px;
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
        pointer-events: none;
    }

    .input-premium {
        width: 100%;
        padding: 14px 16px 14px 48px;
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
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1);
    }

    .input-premium:disabled {
        background: #f1f5f9;
        color: var(--slate-400);
        cursor: not-allowed;
    }

    /* Botones de acción */
    .sticky-actions-panel {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .btn-action-main {
        width: 100%;
        padding: 18px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
    }

    .btn-save-changes {
        background: var(--sena-green);
        color: white;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.2);
    }

    .btn-save-changes:hover {
        background: var(--sena-dark-green);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(57, 169, 0, 0.3);
    }

    .btn-discard-changes {
        background: #f1f5f9;
        color: var(--slate-600);
    }

    .btn-discard-changes:hover {
        background: #e2e8f0;
        color: var(--slate-800);
    }
</style>

<div class="main-content premium-edit-wrapper">
    <!-- Breadcrumbs -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700;">
        <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <a href="<?php echo BASE_PATH; ?>centro_formacion" style="color: var(--slate-400); text-decoration: none;">Centros</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <span style="color: var(--sena-green);">Editar Centro</span>
    </div>

    <!-- Hero Header -->
    <div class="edit-hero">
        <div class="hero-container">
            <div class="hero-icon-box">
                <i data-lucide="edit-3" style="width: 36px; height: 36px;"></i>
            </div>
            <div class="hero-text">
                <h1>Modificar Centro</h1>
                <p>Edite los parámetros institucionales y credenciales del centro <strong><?php echo htmlspecialchars($it['cent_nombre']); ?></strong>.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="<?php echo BASE_PATH; ?>centro_formacion/editar/<?php echo $it['cent_id']; ?>">
        <div class="form-layout-container">
            <!-- Columna de Datos -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca;">
                        <i data-lucide="alert-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <!-- Sección: Identidad -->
                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="building"></i>
                        Identidad del Centro
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group">
                            <label class="field-label">Código del Centro (No editable)</label>
                            <div class="input-wrapper">
                                <i data-lucide="hash"></i>
                                <input type="text" class="input-premium" value="<?php echo htmlspecialchars($it['cent_id']); ?>" disabled>
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Nombre Institucional</label>
                            <div class="input-wrapper">
                                <i data-lucide="info"></i>
                                <input type="text" name="cent_nombre" required class="input-premium" 
                                       value="<?php echo htmlspecialchars($it['cent_nombre']); ?>" placeholder="Nombre del centro">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección: Credenciales y Seguridad -->
                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="shield-check"></i>
                        Credenciales y Seguridad
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group">
                            <label class="field-label">Correo Administrativo</label>
                            <div class="input-wrapper">
                                <i data-lucide="mail"></i>
                                <input type="email" name="correo" required class="input-premium" 
                                       value="<?php echo htmlspecialchars($it['correo'] ?? ''); ?>" placeholder="admin@sena.edu.co">
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Estado de Acceso</label>
                            <div class="input-wrapper">
                                <i data-lucide="activity"></i>
                                <select name="estado" class="input-premium" style="appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2364748b\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9 6 6 6-6\'/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 16px center; background-size: 16px;">
                                    <option value="Activo" <?php echo (($it['estado'] ?? 'Activo') == 'Activo') ? 'selected' : ''; ?>>Estado: Activo</option>
                                    <option value="Inactivo" <?php echo (($it['estado'] ?? '') == 'Inactivo') ? 'selected' : ''; ?>>Estado: Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="field-group" style="grid-column: span 2;">
                            <label class="field-label">Nueva Contraseña (Opcional)</label>
                            <div class="input-wrapper">
                                <i data-lucide="lock"></i>
                                <input type="password" name="password" class="input-premium" placeholder="Dejar en blanco para conservar la actual">
                            </div>
                            <p style="font-size: 11px; color: var(--slate-500); margin-top: 8px; font-weight: 600;">
                                <i data-lucide="alert-triangle" style="width: 12px; vertical-align: middle;"></i>
                                Solo complete este campo si desea cambiar la contraseña de acceso administrativa de este centro.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna lateral: Acciones -->
            <div class="sticky-actions-panel">
                <div class="premium-card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px;">Acciones de Edición</h3>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <button type="submit" class="btn-action-main btn-save-changes">
                            <i data-lucide="save"></i>
                            Actualizar Información
                        </button>
                        <a href="<?php echo BASE_PATH; ?>centro_formacion" class="btn-action-main btn-discard-changes">
                            <i data-lucide="x-circle"></i>
                            Descartar
                        </a>
                    </div>
                </div>

                <div style="background: linear-gradient(135deg, #39A900 0%, #007832 100%); color: white; padding: 32px; border-radius: 32px; box-shadow: 0 10px 30px rgba(57, 169, 0, 0.2);">
                    <h4 style="font-size: 18px; font-weight: 900; margin: 0 0 12px;">Control Admin</h4>
                    <p style="font-size: 13px; opacity: 0.9; line-height: 1.6; margin: 0;">
                        Al actualizar el correo o contraseña, el nuevo centro deberá usar estas credenciales en su próximo inicio de sesión.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
