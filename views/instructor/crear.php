<?php
// Vista de crear instructor (Vista Administrativa Premium)
// Los datos vienen del controlador: $pageTitle, $centros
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
        --bg-light: #f8fafc;
    }

    /* Container */
    .premium-form-container {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* Hero Section */
    .create-hero {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        padding: 60px 40px;
        border-radius: 0 0 40px 40px;
        color: white;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .create-hero::after {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(57, 169, 0, 0.15) 0%, transparent 70%);
        border-radius: 50%;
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
        font-size: 42px;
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
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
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

    /* Grid de Campos */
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
        font-size: 12px;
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
        transition: color 0.3s ease;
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
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .input-premium:focus {
        background: white;
        border-color: var(--sena-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(57, 169, 0, 0.1);
    }

    .input-premium:focus + i {
        color: var(--sena-green);
    }

    /* Select Custom */
    .select-premium {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
    }

    /* Botones de Acción */
    .actions-panel-sticky {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .btn-action-main {
        width: 100%;
        padding: 20px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
    }

    .btn-save-record {
        background: var(--sena-green);
        color: white;
        box-shadow: 0 10px 25px rgba(57, 169, 0, 0.3);
    }

    .btn-save-record:hover {
        background: var(--sena-dark-green);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(57, 169, 0, 0.4);
    }

    .btn-cancel-record {
        background: #f1f5f9;
        color: var(--slate-600);
        text-decoration: none;
    }

    .btn-cancel-record:hover {
        background: #e2e8f0;
        color: var(--slate-800);
    }

    /* Info Sidebar Card */
    .sidebar-info-card {
        background: linear-gradient(135deg, #064e3b 0%, #39A900 100%);
        color: white;
        padding: 32px;
        border-radius: 32px;
        position: relative;
        overflow: hidden;
    }

    .sidebar-info-card::before {
        content: '';
        position: absolute;
        bottom: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    @media (max-width: 1024px) {
        .form-content-container { grid-template-columns: 1fr; }
        .hero-container { flex-direction: column; text-align: center; }
        .form-grid-premium { grid-template-columns: 1fr; }
    }
</style>

<div class="main-content premium-create-wrapper">
    <!-- Breadcrumbs -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 20px; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700;">
        <a href="<?php echo BASE_PATH; ?>" style="color: var(--slate-400); text-decoration: none;">Dashboard</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <a href="<?php echo BASE_PATH; ?>instructor" style="color: var(--slate-400); text-decoration: none;">Instructores</a>
        <span style="color: var(--slate-300);"><i data-lucide="chevron-right" style="width: 14px;"></i></span>
        <span style="color: var(--sena-green);">Nuevo Registro</span>
    </div>

    <!-- Hero Section -->
    <div class="create-hero">
        <div class="hero-container">
            <div class="hero-icon-box">
                <i data-lucide="user-plus" style="width: 48px; height: 48px;"></i>
            </div>
            <div class="hero-text">
                <h1>Nuevo Instructor</h1>
                <p>Ingrese los datos personales y profesionales para habilitar el acceso al sistema.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="<?php echo BASE_PATH; ?>instructor/crear">
        <div class="form-content-container">
            <!-- Columna Principal -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div style="background: #fee2e2; color: #991b1b; padding: 20px 24px; border-radius: 20px; display: flex; align-items: center; gap: 12px; font-weight: 700; border: 1px solid #fecaca;">
                        <i data-lucide="alert-triangle"></i>
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <!-- Sección 1: Datos Personales -->
                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="user"></i>
                        Información Personal
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group">
                            <label class="field-label">Nombres Completos</label>
                            <div class="input-wrapper">
                                <i data-lucide="info"></i>
                                <input type="text" name="inst_nombres" required class="input-premium" 
                                       placeholder="Ej: Juan Antonio" value="<?php echo $_SESSION['old_input']['inst_nombres'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Apellidos Completos</label>
                            <div class="input-wrapper">
                                <i data-lucide="info"></i>
                                <input type="text" name="inst_apellidos" required class="input-premium" 
                                       placeholder="Ej: Pérez Rodríguez" value="<?php echo $_SESSION['old_input']['inst_apellidos'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Correo Electrónico</label>
                            <div class="input-wrapper">
                                <i data-lucide="mail"></i>
                                <input type="email" name="inst_correo" required class="input-premium" 
                                       placeholder="nombre@sena.edu.co" value="<?php echo $_SESSION['old_input']['inst_correo'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Teléfono de Contacto</label>
                            <div class="input-wrapper">
                                <i data-lucide="phone"></i>
                                <input type="text" name="inst_telefono" class="input-premium" 
                                       placeholder="300 000 0000" value="<?php echo $_SESSION['old_input']['inst_telefono'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección 2: Configuración de Acceso -->
                <div class="premium-card">
                    <div class="premium-card-title">
                        <i data-lucide="settings"></i>
                        Asignación y Seguridad
                    </div>
                    <div class="form-grid-premium">
                        <div class="field-group">
                            <label class="field-label">Centro de Formación</label>
                            <div class="input-wrapper">
                                <i data-lucide="building"></i>
                                <select name="centro_formacion_cent_id" required class="input-premium select-premium">
                                    <option value="">Seleccione un centro...</option>
                                    <?php foreach ($centros as $centro): ?>
                                        <option value="<?php echo $centro['cent_id']; ?>">
                                            <?php echo htmlspecialchars($centro['cent_nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Estado Inicial</label>
                            <div class="input-wrapper">
                                <i data-lucide="check-circle"></i>
                                <select name="inst_estado" required class="input-premium select-premium">
                                    <option value="Activo">Estado: Activo</option>
                                    <option value="Inactivo">Estado: Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="field-group" style="grid-column: span 2;">
                            <label class="field-label">Contraseña Temporal</label>
                            <div class="input-wrapper">
                                <i data-lucide="lock"></i>
                                <input type="password" name="inst_password" class="input-premium" 
                                       placeholder="Dejar en blanco para asignar '123456' automáticamente">
                            </div>
                            <p style="font-size: 11px; color: var(--slate-500); margin-top: 8px; font-weight: 600;">
                                <i data-lucide="info" style="width: 12px; height: 12px; vertical-align: middle;"></i>
                                Se recomienda que el instructor cambie su contraseña en el primer inicio de sesión.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna lateral: Acciones -->
            <div class="actions-panel-sticky">
                <div class="premium-card" style="padding: 24px;">
                    <h3 style="font-size: 15px; font-weight: 800; color: var(--slate-800); margin: 0 0 20px;">Acciones de Registro</h3>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <button type="submit" class="btn-action-main btn-save-record">
                            <i data-lucide="save"></i>
                            Guardar Registro
                        </button>
                        <a href="<?php echo BASE_PATH; ?>instructor" class="btn-action-main btn-cancel-record">
                            <i data-lucide="x"></i>
                            Cancelar
                        </a>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="sidebar-info-card">
                    <h4 style="font-size: 18px; font-weight: 900; margin: 0 0 12px;">Ayuda</h4>
                    <p style="font-size: 13px; opacity: 0.9; line-height: 1.6; margin: 0;">
                        Al completar este formulario, el instructor será habilitado para gestionar su agenda y perfiles técnicos de manera inmediata.
                    </p>
                    <div style="margin-top: 24px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="shield-check" style="width: 20px; height: 20px;"></i>
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase;">Seguridad SENA</span>
                    </div>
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
